# Analisis Audit Source Code dan Alur BPMN To-Be: Pendaftaran Jamaah Mandiri

**Objek Penelitian:** PT Zein Internasional (Zein Tour)  
**Diagram Terkait:** **Gambar 3.7 BPMN To-Be Pendaftaran Jamaah Mandiri**  
**File Diagram:**
- `dokumentasi-bpmn/to-be/bpmn-to-be-pendaftaran-jamaah-mandiri.png`
- `dokumentasi-bpmn/to-be/bpmn-to-be-pendaftaran-jamaah-mandiri.drawio`

---

## 1. Tujuan dan Ruang Lingkup Audit

Audit dilakukan secara langsung terhadap *source code* aplikasi web Zein Tour (Laravel) untuk memastikan diagram **Gambar 3.7 BPMN To-Be Pendaftaran Jamaah Mandiri** merepresentasikan implementasi aktual sistem — bukan asumsi, rancangan ideal, ataupun penambahan fitur baru.

Tidak ada *source code* aplikasi Laravel yang diubah selama proses audit dan pembuatan diagram.

---

## 2. Daftar Komponen Source Code yang Diaudit

| Komponen | Lokasi File | Peran dalam Pendaftaran Mandiri |
|---|---|---|
| **Routes** | `routes/web.php` | Mendefinisikan route publik (`/paket/{slug}/daftar`), autentikasi (`/daftar`, `/login`, `/auth/google`), area jamaah (`/jamaah/pendaftaran`, `/my-registration`) dengan middleware `['auth', 'jamaah']`. |
| **Auth Controller** | `app/Http/Controllers/Auth/RegisterController.php` & `LoginController.php` | Registrasi akun (melalui Better Auth + tabel `users` dengan `role = 'jamaah'`, `is_active = true`) dan login terpadu. Mendukung penyimpanan `registration_referral_agent_id` dari parameter `?ref=`. |
| **Auth Request** | `app/Http/Requests/RegisterRequest.php` | Validasi registrasi akun: `name`, `email` (unik), `phone` (format `08`/`628`, unik), `password` (min. 8, `confirmed`), `referral_code` (opsional). |
| **Landing Controller** | `app/Http/Controllers/LandingController.php` (`paketDaftar`) | Entry point `/paket/{slug}/daftar`: memeriksa autentikasi (`url.intended` ke `/login`), mengalihkan Admin/Agen ke form manual, memeriksa paket aktif & kuota, memeriksa `hasActiveRegistration()`, lalu mengarahkan ke `jamaah.registration.create`. |
| **Registration Controller** | `app/Http/Controllers/Jamaah/RegistrationController.php` | `create()` menampilkan formulir pendaftaran (paket aktif dengan sisa kuota > 0); `store()` menjalankan guard identitas, transaksi DB + `lockForUpdate()`, penyimpanan data & dokumen, pembuatan invoice, pembaruan status, dan `AuditLog`. |
| **Validation Request** | `app/Http/Requests/StoreRegistrationRequest.php` | Validasi input formulir pendaftaran Tahap 1, termasuk `withValidator()` untuk `hasActiveRegistration()`, status aktif paket/varian/tipe kamar, dan pemeriksaan awal sisa kuota. |
| **Identity Guard** | `app/Services/RegistrationIdentityGuard.php` | Validasi Tahap 2 (`assertUniqueForDeparture`): mencegah duplikasi NIK dan No. Paspor baik di dalam satu formulir yang sama maupun terhadap pendaftaran aktif lain pada paket & varian yang sama. |
| **Model** | `app/Models/User.php`, `Registration.php`, `RegistrationMember.php` | Relasi akun-pendaftaran-anggota, konstanta status (`menunggu_verifikasi_dokumen`, `menunggu_pembayaran_dp`, dll.), generator nomor registrasi (`REG-YYMMNNN`), perhitungan harga resmi (`calculateOfficialTotalPrice()`), dan mutator digit-only pada NIK/No. KK. |
| **Migrations** | `create_registrations_table`, `create_registration_members_table`, `create_invoices_table` (beserta migrasi lanjutan) | Struktur tabel `registrations`, `registration_members`, `invoices`, `jamaah_documents`, serta kolom `registration_source`, `agent_id`, `has_ktp`, `marital_status`, dan data kesehatan. |
| **Views** | `resources/views/auth/register.blade.php`, `resources/views/jamaah/registration/create.blade.php` | Form registrasi akun (termasuk tombol Google OAuth) dan form pendaftaran paket yang me-render komponen bersama `shared.registration-form` dengan `registrationMode = 'jamaah'`. |

---

## 3. Temuan Utama Hasil Audit

### 3.1 Autentikasi Merupakan Prasyarat Wajib
Pengguna **tidak dapat** mengisi atau mengirim formulir pendaftaran paket tanpa login. Seluruh route `/jamaah/pendaftaran` dan `/my-registration` dilindungi middleware `['auth', 'jamaah']`.
- Jika pengguna belum memiliki akun, pendaftaran akun dilakukan melalui `/daftar` (`RegisterController`) atau Google OAuth (`/auth/google`), yang secara otomatis menetapkan `role = 'jamaah'` dan `is_active = true`, lalu langsung meloginkan pengguna (`Auth::login($user)`).
- Jika pengguna belum login dan langsung mengakses `/paket/{slug}/daftar`, sistem menyimpan `url.intended` lalu mengarahkan ke `/login`.

### 3.2 Pemeriksaan Pendaftaran Aktif (1 Akun = 1 Pendaftaran Aktif)
Metode `User::hasActiveRegistration()` memeriksa apakah user sudah memiliki baris `registrations` dengan status selain `berangkat`, `selesai`, dan `dibatalkan`.
- Pemeriksaan dilakukan pada `LandingController::paketDaftar()`, `Jamaah\RegistrationController::create()`, dan diulang pada `StoreRegistrationRequest::withValidator()`.
- Jika **YA** (sudah ada pendaftaran aktif), pengguna tidak dapat membuka/mengirim formulir baru dan langsung diarahkan ke `/my-registration` dengan pesan peringatan (`warning`).

### 3.3 Informasi dan Dokumen pada Formulir Pendaftaran
Calon jamaah dapat mendaftarkan **1 atau lebih anggota keluarga** (`members` rule `min:1`) dalam satu pendaftaran mandiri:
- **Pilihan paket:** `package_id` (wajib, status `aktif`), `package_variant_id` (wajib jika paket memiliki varian aktif), `room_type` (`quad`/`triple`/`double`), dan `referral_code` (opsional).
- **Data wajib per anggota:** `name`, `birth_place`, `birth_date`, `gender` (`laki-laki`/`perempuan`), `nik` (tepat 16 digit angka), `address`, `no_kk` (tepat 16 digit angka), `relationship` (`diri_sendiri`/`suami`/`istri`/`anak`/`orang_tua`/`saudara`).
- **Dokumen wajib:**
  - `ktp_file` (wajib jika `has_ktp` bernilai `true`; format `jpg, jpeg, png, webp`, maks. 10 MB).
  - `kk_file` (wajib; format `jpg, jpeg, png, webp`, maks. 10 MB).
- **Data & dokumen opsional/pelengkap:** `no_passport`, `passport_file`, `marital_status`, `last_education`, `occupation`/`occupation_other`, `medical_conditions`, `covid_vaccine_dose`, `marriage_book_file`, `birth_certificate_file`, `ijazah_file`, `pas_foto_file`, `visa_file`, `vaccine_file`, serta persetujuan `agreement` (`sometimes|accepted`).

### 3.4 Validasi Bertahap Sebelum Penyimpanan Database
Implementasi `Jamaah\RegistrationController::store()` memisahkan proses validasi ke dalam beberapa tahap berurutan:
1. **Tahap 1 — Validasi Formulir & Format Data (`StoreRegistrationRequest`)**
   - Otorisasi `isJamaah()`, kelengkapan kolom wajib, format NIK & No. KK tepat 16 digit angka, tipe & ukuran berkas ≤ 10 MB, validitas kode referral (jika diisi), keberadaan pendaftaran aktif, status aktif paket/varian/tipe kamar, serta pengecekan awal sisa kuota.
   - Jika gagal → redirect kembali ke formulir dengan `withInput()` dan pesan error per field (mendukung perbaikan & pengajuan ulang).
2. **Tahap 2 — Pemeriksaan Duplikasi Identitas (`RegistrationIdentityGuard::assertUniqueForDeparture()`)**
   - Memeriksa apakah terdapat NIK atau No. Paspor yang muncul lebih dari sekali di dalam formulir yang sama.
   - Memeriksa ke database apakah NIK atau No. Paspor sudah terdaftar aktif pada `package_id` dan `package_variant_id` yang sama (selain status `dibatalkan`/`selesai` dan bukan pembatalan `approved`).
   - Pemeriksaan ini dijalankan di awal `store()` dan **diulang kembali** di dalam `DB::transaction()` setelah row lock.
   - Jika duplikat → melempar `ValidationException` sehingga pengguna kembali ke formulir dengan pesan error untuk memperbaiki data.
3. **Tahap 3 — Pemeriksaan Kuota Aman Konkurensi (`DB::beginTransaction()` + `lockForUpdate()`)**
   - Mengunci record `Package` dan `PackageVariant` yang aktif, lalu memastikan `remaining_quota >= $memberCount`.
   - Jika kuota tidak mencukupi / habis → `DB::rollBack()` dan redirect kembali ke formulir dengan `withInput()` dan pesan error `error`.

### 3.5 Penyimpanan Data, Pembuatan Invoice, dan Respons Akhir
Jika seluruh validasi berhasil dan kuota mencukupi:
1. Membuat record `registrations` (awalnya `status = menunggu_verifikasi_dokumen`, otomatis menghasilkan `registration_number` berformat `REG-YYMMNNN`, serta menetapkan `registration_source = 'agen'` jika terhubung dengan kode referral agen aktif, atau `'website'` jika murni mandiri).
2. Mengunggah dan mengompresi dokumen melalui `ImageUploadService`, lalu menyimpan record `registration_members` (`document_status = menunggu_verifikasi`) dan `jamaah_documents` (`status = menunggu_verifikasi`).
3. Jika `relationship === 'diri_sendiri'`, menyinkronkan `birth_place`, `birth_date`, `gender`, dan `address` ke profil `users`.
4. Menghitung total harga resmi dari database (`calculateOfficialTotalPrice()`) dan membuat record `invoices` dengan `total_paid = 0` dan `due_date = +7 hari`.
5. Memperbarui `registrations.status` menjadi **`menunggu_pembayaran_dp`** (tidak menunggu persetujuan verifikasi admin terlebih dahulu untuk masuk ke tahap DP).
6. Menjalankan `DB::commit()`, menghapus session referral, dan mencatat `AuditLog` (`registration_created`).
7. Jika terjadi kegagalan sistem saat transaksi, sistem menjalankan `DB::rollBack()`, menghapus file fisik yang sempat terunggah, dan mengembalikan pengguna ke formulir dengan pesan error.
8. Jika sukses, sistem mengarahkan ke `/my-registration` dengan pesan sukses: *"Pendaftaran berhasil dikirim! Dokumen Anda sedang menunggu verifikasi oleh tim PT. Zein Internasional."*

---

## 4. Pemetaan Alur Diagram Gambar 3.7

**Pool:** `Proses Pendaftaran Jamaah Mandiri`  
**Lane (2):** `Calon Jamaah` dan `Sistem Zein Tour`

| No | Lane | Jenis Elemen | Nama Aktivitas / Kondisi | Dasar Kode |
|---|---|---|---|---|
| 1 | Calon Jamaah | Start Event | Mulai | — (1 Start Event) |
| 2 | Calon Jamaah | User Task | Registrasi Akun atau Login | `RegisterController`, `LoginController`, `GoogleAuthController` |
| 3 | Calon Jamaah | User Task | Mengakses Halaman Pendaftaran | `GET /jamaah/pendaftaran`, `GET /paket/{slug}/daftar` |
| 4 | Sistem Zein Tour | Service Task | Memeriksa Pendaftaran Aktif Akun | `User::hasActiveRegistration()` |
| 5 | Sistem Zein Tour | Exclusive Gateway | Sudah ada daftar aktif? | Cabang `YA` / `TIDAK` |
| 6 | Sistem Zein Tour | Service Task | Menampilkan Peringatan & Status Pendaftaran | Redirect `/my-registration` (`with('warning', ...)`) |
| 7 | Calon Jamaah | User Task | Memilih Paket, Varian & Tipe Kamar | `shared.registration-form` (`package_id`, `package_variant_id`, `room_type`) |
| 8 | Calon Jamaah | User Task | Mengisi Data Jamaah & Unggah Dokumen | `members[]`, biodata, NIK/KK, KTP, KK & berkas pelengkap |
| 9 | Calon Jamaah | User Task | Mengirim Formulir Pendaftaran | `POST /jamaah/pendaftaran` |
| 10 | Sistem Zein Tour | Service Task | Memvalidasi Formulir & Format Data | `StoreRegistrationRequest` + `withValidator()` |
| 11 | Sistem Zein Tour | Exclusive Gateway | Format data valid? | Cabang `YA` / `TIDAK` |
| 12 | Sistem Zein Tour | Service Task | Menampilkan Pesan Error Validasi Formulir | Redirect back `withInput()` → kembali ke *Mengisi Data Jamaah & Unggah Dokumen* |
| 13 | Sistem Zein Tour | Service Task | Memeriksa Duplikasi NIK/Paspor & Kuota | `RegistrationIdentityGuard` + `lockForUpdate()` |
| 14 | Sistem Zein Tour | Exclusive Gateway | Unik & kuota cukup? | Cabang `YA` / `TIDAK` |
| 15 | Sistem Zein Tour | Service Task | Menampilkan Error Duplikasi / Kuota Habis | `ValidationException` / `DB::rollBack()` → kembali ke *Memilih Paket, Varian & Tipe Kamar* |
| 16 | Sistem Zein Tour | Service Task | Menyimpan Data, Dokumen & Invoice DP | `registrations`, `registration_members`, `jamaah_documents`, `invoices` |
| 17 | Sistem Zein Tour | Service Task | Menetapkan Status & Audit Log | `status = menunggu_pembayaran_dp`, `AuditLog::record()` |
| 18 | Sistem Zein Tour | Service Task | Menampilkan Konfirmasi & Status Pendaftaran | Redirect `/my-registration` (`with('success', ...)`) |
| 19 | Sistem Zein Tour | Exclusive Gateway | *(Gateway penggabung)* | Menggabungkan jalur *peringatan aktif* dan *konfirmasi berhasil* |
| 20 | Sistem Zein Tour | End Event | Selesai | — (1 End Event) |

---

## 5. Catatan Validasi dan Ketidakpastian Audit

1. **Kepatuhan Aturan BPMN 2.0:**
   - Jumlah Start Event: **1**
   - Jumlah End Event: **1**
   - Jumlah Lane: **2** (`Calon Jamaah`, `Sistem Zein Tour`)
   - Label gateway percabangan: **`YA`** dan **`TIDAK`**
   - Jalur hasil akhir ganda (ditolak karena sudah punya pendaftaran aktif vs berhasil disimpan) digabungkan melalui **1 Exclusive Gateway penggabung** menuju 1 End Event.
   - Seluruh pengulangan (`loop`) sesuai mekanisme aktual `redirect()->back()->withInput()` pada Laravel.
2. **Konsistensi Kode Referral pada Jalur Mandiri:**
   - Di dalam `Jamaah\RegistrationController::store()`, jika calon jamaah mengisi kode referral agen aktif (atau datang lewat link `?ref=`), `registration_source` diset `'agen'` walaupun pendaftaran dilakukan sendiri oleh jamaah. Hal ini dicatat sebagai catatan implementasi; aktivitas pendaftaran manual oleh agen sendiri tetap terpisah di **Gambar 3.8**.
3. **Pemeriksaan Persetujuan (`agreement`):**
   - Pada `StoreRegistrationRequest`, aturan `agreement` menggunakan `'sometimes', 'accepted'`, sehingga hanya divalidasi apabila field `agreement` dikirimkan dalam payload.
4. **Keterkaitan Dokumen Pelengkap Pasca-Pendaftaran:**
   - Upload ulang dokumen yang ditolak Admin (`updateMemberDocument`) dan upload dokumen tahap keberangkatan (`uploadDepartureDocument`) terjadi **setelah** proses pendaftaran mandiri selesai sehingga tidak dimasukkan ke Gambar 3.7 agar batas proses tetap fokus dan konsisten dengan Gambar 3.8–3.10.
