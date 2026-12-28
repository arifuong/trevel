# Analisis Audit Source Code dan Alur BPMN To-Be: Pendaftaran Jamaah melalui Agen

**Objek Penelitian:** PT Zein Internasional (Zein Tour)  
**Diagram Terkait:** **Gambar 3.8 BPMN To-Be Pendaftaran Jamaah melalui Agen**  
**File Diagram:**
- `dokumentasi-bpmn/to-be/bpmn-to-be-pendaftaran-jamaah-agen.png`
- `dokumentasi-bpmn/to-be/bpmn-to-be-pendaftaran-jamaah-agen.drawio`

---

## 1. Tujuan dan Ruang Lingkup Audit

Audit dilakukan secara langsung terhadap *source code* aplikasi web Zein Tour (Laravel) pada fitur pendaftaran jamaah yang dilakukan oleh **Agen** melalui portal `/agen/*`. Diagram **Gambar 3.8** hanya menggambarkan alur yang benar-benar terimplementasi di *source code*, tanpa menambahkan fitur baru atau mencampurnya dengan alur pendaftaran mandiri (Gambar 3.7).

Tidak ada file aplikasi Laravel yang diubah selama proses audit dan pembuatan diagram.

---

## 2. Daftar Komponen Source Code yang Diaudit

| Komponen | Lokasi File | Peran dalam Pendaftaran melalui Agen |
|---|---|---|
| **Routes** | `routes/web.php` | Mendefinisikan login tunggal (`/login`), grup route agen (`prefix('agen')`, middleware `['auth', 'agen']`), menu booking (`/agen/bookings`), formulir pendaftaran (`/agen/pendaftaran-manual`), detail paket, penyimpanan (`POST /agen/pendaftaran-manual`), serta pengaturan akun (`/agen/pengaturan-akun`). |
| **Auth Controller** | `app/Http/Controllers/Auth/LoginController.php` | Memverifikasi kredensial melalui Better Auth, memeriksa `agent_status === 'approved'` dan `is_active === true`, lalu mengarahkan agen ke `agen.bookings.index`. |
| **Middleware** | `app/Http/Middleware/AgenMiddleware.php` | Memastikan setiap request ke `/agen/*` dilakukan oleh user terautentikasi dengan `role = 'agen'`, `is_active = true`, dan `agent_status = 'approved'`. Jika tidak memenuhi, dialihkan ke `/login` (atau `403` untuk JSON). |
| **Profile Readiness** | `app/Services/AgentProfileReadiness.php` | Memvalidasi kelengkapan nama asli dan nomor WhatsApp aktif agen (format `08`/`628`, bukan nomor *placeholder*, tidak dipakai akun lain) sebelum agen dapat melakukan pendaftaran pertamanya. |
| **Registration Controller** | `app/Http/Controllers/Admin/ManualRegistrationController.php` | `create()` memeriksa kesiapan profil agen dan memuat paket aktif berkuota; `store()` memvalidasi input, usia < 17 tahun, keunikan NIK/Paspor, kuota dengan *row lock*, menyimpan data dengan atribusi agen, membuat invoice, mencatat *audit log*, lalu mengarahkan ke `agen.bookings.show`. |
| **Identity Guard** | `app/Services/RegistrationIdentityGuard.php` | Memeriksa duplikasi NIK dan No. Paspor terhadap pendaftaran aktif lain pada `package_id` dan `package_variant_id` yang sama (dijalankan di awal `store()` dan diulang di dalam `DB::transaction()`). |
| **Booking Controller** | `app/Http/Controllers/Agen/AgenBookingController.php` | Menampilkan daftar booking milik agen (`index()`), detail booking & status dokumen (`show()`), serta endpoint upload ulang dokumen perbaikan dan pengajuan pembatalan. |
| **Models** | `app/Models/User.php`, `Registration.php`, `RegistrationMember.php` | Relasi `created_by`, `agent_id`, `user_id` (nullable), atribut `registration_source`, konstanta status `menunggu_verifikasi_dokumen` dan `menunggu_verifikasi`, serta helper `calculateOfficialTotalPrice()`. |
| **Migrations** | `2026_11_30_120000_add_agent_onboarding_and_registration_source.php`, `2026_11_30_120400_add_assigned_agent_to_registrations.php`, `2026_12_10_000001_allow_unlinked_manual_registrations.php` | Menambahkan kolom `agent_code`, `agent_status`, `agent_id`, `registration_source`, `contact_email`, `contact_phone`, serta mengizinkan `user_id` dan `relationship` bernilai `null` pada pendaftaran manual. |
| **Views** | `resources/views/admin/manual-registration/create.blade.php` | Menggunakan komponen bersama `shared.registration-form` dengan `registrationMode = 'agen'` dan `storeRoute = route('agen.manual-registration.store')`. |

---

## 3. Temuan Utama & Perbedaan Aktual terhadap Pendaftaran Mandiri

### 3.1 Autentikasi & Pemeriksaan Hak Akses Agen
- Agen masuk melalui portal login tunggal `/login` (`LoginController::login()`).
- Sistem menolak login agen apabila kredensial salah, `agent_status` masih `pending`/`rejected`, atau `is_active` bernilai `false`.
- Setiap akses ke route `/agen/*` juga dijaga `AgenMiddleware`.

### 3.2 Pemeriksaan Kesiapan Profil Agen (`AgentProfileReadiness`)
- Pemeriksaan **hanya dijalankan sebelum agen memiliki pendaftaran pertamanya** (tidak ada record `registrations` dengan `agent_id = user.id` atau `created_by = user.id`).
- Apabila nama profil kosong/berupa *placeholder* atau nomor WhatsApp tidak valid/dipakai akun lain, sistem mengalihkan agen ke `/agen/pengaturan-akun` dengan pesan error untuk melengkapi profil terlebih dahulu.

### 3.3 Ketentuan Khusus Formulir Pendaftaran Agen
Berbeda dari pendaftaran mandiri (Gambar 3.7), pendaftaran melalui agen menerapkan aturan berikut:
- **1 jamaah per booking:** Rule validasi `members` adalah `required|array|size:1` (tidak dapat mendaftarkan banyak anggota keluarga sekaligus dalam satu transaksi).
- **Kontak penanggung jawab wajib salah satu:** `penanggung_jawab.email` dan `penanggung_jawab.phone` menggunakan rule `required_without`, sehingga agen wajib mengisi minimal email **atau** nomor WhatsApp.
- **Tidak membuat akun baru:** Pendaftaran manual **tidak** membuat record `users` baru. `user_id` hanya ditautkan apabila **email dan nomor WhatsApp keduanya** cocok dengan akun `jamaah` yang sudah ada; jika tidak cocok, `user_id` disimpan `null` dan kontak dicatat pada `contact_email`/`contact_phone`.
- **Syarat usia < 17 tahun:** Jika usia jamaah pada tanggal pendaftaran kurang dari 17 tahun, `birth_certificate_file` (Akta Kelahiran) **wajib diunggah**.
- **Atribut dokumen lain:** `nik` dan `no_kk` tepat 16 digit angka, `birth_date` tidak boleh di masa depan, berkas maksimal 10 MB (`ktp_file`/`kk_file`/lainnya `nullable` saat submit awal, `pas_foto_file` khusus gambar).

### 3.4 Validasi Duplikasi Identitas & Kuota
1. **Tahap 1 (`$request->validate()` + cek usia < 17 tahun):** Jika tidak valid → redirect kembali `withInput()` dengan pesan error validasi agar agen memperbaiki data.
2. **Tahap 2 (`RegistrationIdentityGuard::assertUniqueForDeparture()` + `DB::transaction()` + `lockForUpdate()`):**
   - Memeriksa apakah NIK atau No. Paspor sudah terdaftar aktif pada `package_id` dan `package_variant_id` yang sama.
   - Mengunci baris `Package` dan `PackageVariant` untuk memastikan `remaining_quota >= 1`.
   - Jika duplikat atau kuota habis → `ValidationException` / `DB::rollBack()`, lalu kembali ke formulir dengan `withInput()` dan pesan error.

### 3.5 Penyimpanan Data, Atribusi Agen, dan Status Awal
Saat validasi berhasil dan kuota mencukupi:
- Tabel `registrations` disimpan dengan:
  - `user_id` = ID akun jamaah yang cocok (atau `null`)
  - `contact_email`, `contact_phone`
  - `created_by` = `agen.id`
  - `agent_id` = `agen.id`
  - **`registration_source = 'agen'`**
  - **`status = 'menunggu_verifikasi_dokumen'`** *(berbeda dari pendaftaran mandiri yang langsung masuk ke `menunggu_pembayaran_dp`)*
- Tabel `registration_members` disimpan dengan `document_status = 'menunggu_verifikasi'` (`relationship = null`).
- Tabel `jamaah_documents` disinkronkan dengan `status = 'menunggu_verifikasi'`.
- Tabel `document_verification_histories` mencatat riwayat awal (*"Pendaftaran manual oleh Agen {name} — menunggu verifikasi dokumen."*).
- Tabel `invoices` dibuat otomatis dengan harga resmi (`calculateOfficialTotalPrice()`), `total_paid = 0`, dan jatuh tempo DP **7 hari**.
- Mencatat `AuditLog` (`registration_created`), menjalankan `DB::commit()`, lalu redirect ke `/agen/bookings/{registration}` (`agen.bookings.show`) dengan pesan sukses.

---

## 4. Pemetaan Alur Diagram Gambar 3.8

**Pool:** `Proses Pendaftaran Jamaah melalui Agen`  
**Lane (2):** `Agen` dan `Sistem Zein Tour`

| No | Lane | Jenis Elemen | Nama Aktivitas / Kondisi | Dasar Kode |
|---|---|---|---|---|
| 1 | Agen | Start Event | Mulai | — (1 Start Event) |
| 2 | Agen | User Task | Mengakses Website & Login Agen | `GET /login`, `POST /login` |
| 3 | Sistem Zein Tour | Service Task | Memproses Autentikasi & Hak Akses Agen | `LoginController::login()`, `AgenMiddleware` |
| 4 | Sistem Zein Tour | Exclusive Gateway | Agen aktif & disetujui? | Cabang `YA` / `TIDAK` |
| 5 | Sistem Zein Tour | Service Task | Menampilkan Pesan Login / Akses Ditolak | Redirect `/login` + pesan error |
| 6 | Agen | User Task | Membuka Menu Pendaftaran Jamaah | `GET /agen/pendaftaran-manual` |
| 7 | Sistem Zein Tour | Service Task | Memeriksa Kesiapan Profil Agen | `AgentProfileReadiness` |
| 8 | Sistem Zein Tour | Exclusive Gateway | Profil siap? | Cabang `YA` / `TIDAK` |
| 9 | Agen | User Task | Melengkapi Profil Akun Agen | Redirect `/agen/pengaturan-akun` → kembali ke menu pendaftaran |
| 10 | Agen | User Task | Memilih Paket & Mengisi Data 1 Calon Jamaah | `shared.registration-form` (`size:1`, kontak PJ, NIK/KK, berkas) |
| 11 | Agen | User Task | Mengirim Formulir Pendaftaran | `POST /agen/pendaftaran-manual` |
| 12 | Sistem Zein Tour | Service Task | Memvalidasi Data, Kontak & Syarat Usia | `$request->validate()` + aturan usia < 17 th wajib Akta |
| 13 | Sistem Zein Tour | Exclusive Gateway | Data & syarat valid? | Cabang `YA` / `TIDAK` |
| 14 | Sistem Zein Tour | Service Task | Menampilkan Pesan Error Validasi Formulir | Redirect back `withInput()` → kembali ke pengisian data |
| 15 | Sistem Zein Tour | Service Task | Memeriksa Duplikasi NIK/Paspor & Kuota | `RegistrationIdentityGuard` + `lockForUpdate()` |
| 16 | Sistem Zein Tour | Exclusive Gateway | Unik & kuota cukup? | Cabang `YA` / `TIDAK` |
| 17 | Sistem Zein Tour | Service Task | Menampilkan Error Duplikasi / Kuota Habis | `ValidationException` / `DB::rollBack()` → kembali ke pengisian data |
| 18 | Sistem Zein Tour | Service Task | Menyimpan Data, Atribusi Agen & Invoice DP | `registrations` (`registration_source='agen'`), `members`, `documents`, `invoices` |
| 19 | Sistem Zein Tour | Service Task | Menetapkan Status & Audit Log | `menunggu_verifikasi_dokumen`, `DocumentVerificationHistory`, `AuditLog` |
| 20 | Sistem Zein Tour | Service Task | Menampilkan Detail Booking & Sukses | Redirect `agen.bookings.show` |
| 21 | Sistem Zein Tour | Exclusive Gateway | *(Gateway penggabung)* | Menggabungkan jalur *akses ditolak* dan *detail booking sukses* |
| 22 | Agen | User Task | Menerima Informasi Hasil Pendaftaran | Agen melihat hasil proses |
| 23 | Agen | End Event | Selesai | — (1 End Event) |

---

## 5. Catatan Validasi & Batasan Ruang Lingkup

1. **Kepatuhan Aturan BPMN 2.0:**
   - Jumlah Start Event: **1**
   - Jumlah End Event: **1**
   - Jumlah Lane: **2** (`Agen`, `Sistem Zein Tour`)
   - Seluruh aliran antar-lane menggunakan **Sequence Flow** (bukan Message Flow).
   - Label percabangan gateway: **`YA`** dan **`TIDAK`**.
   - Jalur hasil akhir (*akses ditolak* dan *pendaftaran berhasil*) digabungkan melalui **1 Exclusive Gateway penggabung** sebelum `Menerima Informasi Hasil Pendaftaran` dan **1 End Event**.
2. **Alasan Admin Tidak Dimasukkan ke Gambar 3.8:**
   - Sesuai ketentuan struktur diagram yang mewajibkan **tepat dua lane (`Agen` dan `Sistem Zein Tour`)**, proses verifikasi dokumen lanjutan oleh Admin berada di luar batas interaksi agen–sistem pada proses *input* pendaftaran ini (terdokumentasi pada `Admin\RegistrationController` dan alur pengelolaan data **Gambar 3.9**).
3. **Catatan Perbedaan dengan Asumsi Awal:**
   - Pada implementasi aktual, agen **tidak** langsung gagal total tanpa perbaikan ketika terjadi duplikasi NIK/kuota habis — Laravel mengarahkan kembali (`redirect()->back()->withInput()`) dengan pesan error sehingga agen dapat memperbaiki data atau mengganti paket.
   - Pemeriksaan `AgentProfileReadiness` merupakan mekanisme nyata di aplikasi yang mencegah agen mendaftarkan jamaah pertama kali apabila nama/nomor WhatsApp profil belum valid.
