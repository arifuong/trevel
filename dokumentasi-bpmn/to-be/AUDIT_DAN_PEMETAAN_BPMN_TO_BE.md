# Audit Source Code dan Pemetaan BPMN To-Be
**PT Zein Internasional Travel — Aplikasi Laravel 13, PHP, dan MySQL**

Dokumen ini memuat hasil audit *source code* aktual sebagai dasar revisi menyeluruh empat diagram BPMN To-Be pada laporan Kerja Praktik. Seluruh aktivitas, aktor, validasi, dan percabangan hanya merujuk pada implementasi kode yang benar-benar tersedia di repositori.

---

## 1. Aktor yang Ditemukan (Middleware & Hak Akses)

| Aktor | Nilai Role | Middleware | Area Route | Hak Akses Utama |
|---|---|---|---|---|
| **Jamaah** | `jamaah` | `JamaahMiddleware` | `/jamaah/*`, `/my-registration` | Registrasi/login, membuat pendaftaran mandiri (1 pendaftaran aktif per akun), unggah/revisi dokumen, lihat status pendaftaran, pembayaran DP/pelunasan, pembatalan, profil. |
| **Agen** | `agen` (`agent_status = approved`) | `AgenMiddleware` | `/agen/*` | Membuat pendaftaran manual (1 jamaah per booking), melihat daftar/detail booking atribusinya, unggah ulang dokumen perbaikan, kirim pembayaran, ajukan pembatalan, pengaturan akun. |
| **Admin** | `admin` / `super_admin` | `AdminMiddleware` | `/admin/*` | Mengelola paket/varian/master data, melihat daftar seluruh jamaah & pendaftaran, verifikasi dokumen Tahap 1 & Tahap 2, pencatatan & verifikasi pembayaran, menandai pendaftaran selesai, pencarian data, serta laporan & ekspor PDF/CSV. |
| **Sistem Zein Tour** | (Aplikasi) | — | Laravel 13 + MySQL + Better Auth | Autentikasi, pemeriksaan pendaftaran aktif/profil agen, validasi request & keunikan NIK/Paspor, pemeriksaan kuota dengan *row lock*, kompresi & penyimpanan berkas, pembuatan invoice otomatis (jatuh tempo DP 7 hari), pencatatan *audit log*, serta generasi laporan PDF/CSV. |

---

## 2. Daftar Fitur & Temuan Penting dari Source Code

- **Pendaftaran Mandiri** (`Jamaah\RegistrationController`, `StoreRegistrationRequest`, `RegistrationIdentityGuard`):
  - Satu akun hanya diperbolehkan memiliki **1 pendaftaran aktif** (`hasActiveRegistration()`). Jika sudah punya, langsung diarahkan ke `/my-registration`.
  - Dapat mendaftarkan **1 atau lebih anggota keluarga** (`members` rule `min:1`).
  - Wajib memilih paket aktif (`status = aktif`), varian/sub-paket jika ada, dan tipe kamar (`quad`/`triple`/`double`); kode referral agen bersifat opsional.
  - Validasi NIK & No. KK (16 digit angka), keunikan NIK/No. Paspor per keberangkatan (`assertUniqueForDeparture`), serta sisa kuota paket/varian di dalam `DB::transaction` dengan `lockForUpdate()`.
  - Saat berhasil disimpan: dokumen diunggah/dikompresi, status `registration_members.document_status = menunggu_verifikasi`, `Invoice` dibuat (jatuh tempo DP 7 hari), `registrations.status` langsung diset ke `menunggu_pembayaran_dp`, dan pengguna diarahkan ke `/my-registration`.

- **Pendaftaran Melalui Agen** (`Admin\ManualRegistrationController`, `AgentProfileReadiness`, `Agen\AgenBookingController`, `Admin\RegistrationController`):
  - Sebelum membuka formulir pendaftaran pertama, sistem memeriksa kesiapan profil agen (`AgentProfileReadiness`). Jika belum lengkap, diarahkan ke `/agen/pengaturan-akun`.
  - Hanya **1 jamaah per booking** (`members` rule `size:1`).
  - Wajib mengisi **email atau nomor WhatsApp** penanggung jawab (`required_without`).
  - Jika umur jamaah `< 17 tahun` pada tanggal pendaftaran, **Akta Kelahiran wajib diunggah**.
  - Disimpan dengan `created_by = agen.id`, `agent_id = agen.id`, `registration_source = 'agen'`, `document_status = 'menunggu_verifikasi'`, dan `registrations.status = 'menunggu_verifikasi_dokumen'`.
  - **Admin** memverifikasi dokumen melalui `/admin/registrations/{registration}`. Jika ditolak (`rejection_reason` wajib minimal 5 karakter), **Agen** mengunggah ulang dokumen perbaikan melalui `/agen/bookings/{registration}` hingga disetujui Admin dan status berubah ke `menunggu_pembayaran_dp`.

- **Pengelolaan Data Jamaah** (`Admin\JamaahController`, `Admin\RegistrationController`, `Admin\PaymentController`, `RegistrationCompletionService`):
  - **Temuan Penting Audit:** Controller `Admin\JamaahController` **hanya memiliki method `index()`** (daftar seluruh jamaah dari tabel `registration_members` beserta pencarian & filter). **Tidak ditemukan route/fitur ubah biodata jamaah secara langsung oleh Admin.**
  - Pengelolaan aktual oleh Admin dilakukan melalui halaman detail pendaftaran (`/admin/registrations/{registration}`) dan pembayaran (`/admin/payments`), meliputi:
    1. Mengelola & memverifikasi dokumen Tahap 1/Tahap 2 (`verifyMember`, `verifyDepartureDocument`, `updateMemberDocument`, `deleteMemberDocument`).
    2. Mencatat pembayaran tunai/transfer atau memverifikasi bukti pembayaran (`storePayment`, `verify`) yang memperbarui `invoices` dan status pendaftaran.
    3. Menandai pendaftaran individual atau per keberangkatan sebagai **Selesai** (`markCompleted`, `completeDeparture`) bila seluruh syarat terpenuhi.

- **Pencarian Data dan Rekapitulasi Laporan** (`Admin\ReportController`, `PeriodFilterService`):
  - Halaman utama `/admin/reports` menggunakan `resolveTab()` dengan **5 tab terpadu**:
    1. `pendaftaran-jamaah` (alias: `jamaah`, `pendaftaran`, `data-jamaah`)
    2. `pembayaran` (alias: `piutang`)
    3. `berkas-kesiapan` (alias: `dokumen`, `kesiapan`)
    4. `manifest` (alias: `keberangkatan`, dengan kategori ekspor `maskapai`, `hotel`, `visa`)
    5. `rekapitulasi` (default)
  - Mendukung filter periode tanggal (`PeriodFilterService`), kata kunci (`search`), paket, tipe paket, status, sumber pendaftaran, agen, jenis kelamin, dan status pembayaran.
  - Mendukung ekspor file laporan dalam format **PDF** (DomPDF) dan **CSV** (`StreamedResponse`).

---

## 3. Validasi Kepatuhan Aturan BPMN 2.0

| Diagram | File | Start Event | End Event | Percabangan XOR | Loop Perbaikan |
|---|---|---|---|---|---|
| **Gambar 3.7 – Pendaftaran Jamaah Mandiri** | `gambar-3-7-bpmn-to-be-pendaftaran-mandiri.{bpmn,svg,png}` | 1 | 1 | 2 (`Sudah ada daftar aktif?`, `Data valid & kuota cukup?`) | Validasi gagal → kembali ke pengisian formulir |
| **Gambar 3.8 – Pendaftaran Jamaah Melalui Agen** | `gambar-3-8-bpmn-to-be-pendaftaran-agen.{bpmn,svg,png}` | 1 | 1 | 3 (`Profil lengkap?`, `Data valid & kuota cukup?`, `Dokumen disetujui?`) | Profil belum lengkap / Validasi gagal / Dokumen ditolak → kembali ke perbaikan |
| **Gambar 3.9 – Pengelolaan Data Jamaah** | `gambar-3-9-bpmn-to-be-pengelolaan-data-jamaah.{bpmn,svg,png}` | 1 | 1 | 3 (`Jenis pengelolaan?`, `Merge`, `Validasi terpenuhi?`) | Validasi aksi/status gagal → kembali ke detail pendaftaran |
| **Gambar 3.10 – Pencarian Data dan Rekapitulasi Laporan** | `gambar-3-10-bpmn-to-be-pencarian-dan-rekapitulasi-laporan.{bpmn,svg,png}` | 1 | 1 | 2 (`Ekspor laporan?`, `Merge`) | Tidak ada loop; jalur Ya/Tidak menyatu ke 1 End Event |

> **Perbaikan utama dibanding diagram BPMN lama:**
> - Menghilangkan **End Event ganda** (`EndEvent_Berhasil` & `EndEvent_Ditolak`) sehingga setiap diagram hanya memiliki **tepat 1 Start Event dan 1 End Event**.
> - Menambahkan jalur **loop perbaikan data** saat terjadi kegagalan validasi.
> - Menyesuaikan aktivitas **persis dengan implementasi Laravel 13** (termasuk pembedaan jelas antara pendaftaran mandiri dan pendaftaran agen, keberadaan `AgentProfileReadiness`, verifikasi Admin pada jalur agen, ketiadaan fitur edit biodata jamaah di `Admin\JamaahController`, serta 5 tab terpadu + ekspor PDF/CSV di `Admin\ReportController`).
> - Tidak ada file source code aplikasi yang diubah.
