# Analisis Audit Source Code dan Alur BPMN To-Be: Pencarian Data Jamaah

**Objek Penelitian:** PT Zein Internasional (Zein Tour)  
**Diagram Terkait:** **Gambar 3.9 BPMN To-Be Pencarian Data Jamaah**  
**File Diagram:**
- `dokumentasi-bpmn/to-be/bpmn-to-be-pencarian-data-jamaah.png`
- `dokumentasi-bpmn/to-be/bpmn-to-be-pencarian-data-jamaah.drawio`

---

## 1. Tujuan dan Ruang Lingkup Audit

Audit dilakukan secara langsung terhadap *source code* aplikasi web Zein Tour (Laravel) pada fitur pencarian data jamaah di area Admin (`/admin/jamaah`). Diagram **Gambar 3.9** berfokus pada alur aktual pencarian, penyaringan, penanganan hasil ditemukan/tidak ditemukan, serta pembukaan detail pendaftaran jamaah — tanpa menambahkan fitur baru atau mencampurnya dengan proses pendaftaran (Gambar 3.7–3.8) maupun pembuatan laporan (Gambar 3.10).

Tidak ada file aplikasi Laravel yang diubah.

---

## 2. Daftar Komponen Source Code yang Diaudit

| Komponen | Lokasi File | Peran dalam Pencarian Data Jamaah |
|---|---|---|
| **Routes** | `routes/web.php` | Mendefinisikan route utama `GET /admin/jamaah` (`admin.jamaah.index`) dengan middleware `['auth', 'admin']`, serta route detail `GET /admin/registrations/{registration}` (`admin.registrations.show`). |
| **Middleware** | `app/Http/Middleware/AdminMiddleware.php` | Membatasi akses `/admin/*` hanya untuk user terautentikasi dengan `isAdmin()` (`admin` / `super_admin`) dan `is_active = true`. Jika tidak memenuhi, mengalihkan ke `/login` dengan pesan error (atau `403` untuk JSON). |
| **Controller Utama** | `app/Http/Controllers/Admin/JamaahController.php` | Satu-satunya method `index()`: mengambil seluruh baris `registration_members` beserta relasi, menjalankan pencarian server-side (`LIKE`), menerapkan 3 filter dropdown, dan mengembalikan pagination 15 baris/halaman. |
| **Controller Detail** | `app/Http/Controllers/Admin/RegistrationController.php` | Method `show()`: dipanggil saat admin menekan tombol **Lihat Detail** pada baris jamaah untuk membuka informasi lengkap pendaftaran, dokumen, dan pembayaran. |
| **Models** | `app/Models/RegistrationMember.php`, `Registration.php`, `Package.php`, `Invoice.php`, `User.php` | Struktur relasi `registration_members -> registrations -> packages / invoices / users`. |
| **Views** | `resources/views/admin/jamaah/index.blade.php` | Halaman *Data Peserta*: form pencarian & filter `GET`, tabel desktop / kartu mobile (`@forelse`), *empty state* (`@empty`), link *Reset Filter*, tombol *Lihat Detail*, dan pagination links. |

---

## 3. Sumber Data & Mekanisme Pencarian Aktual

### 3.1 Sumber Data Terpusat
Sumber data utama halaman `/admin/jamaah` adalah tabel **`registration_members`**, bukan tabel `users`. Dengan demikian, setiap baris mewakili 1 individu jamaah per pendaftaran — **termasuk jamaah yang tidak memiliki akun login sendiri** (misalnya anak, pasangan, saudara, atau jamaah pendaftaran manual agen/admin).

Relasi yang di-*eager load*:
- `registration` (`registrations`)
- `registration.package` (`packages`)
- `registration.invoice` (`invoices`)
- `registration.user:id,name,email,phone` (`users`)

Urutan default: `latest('registration_members.created_at')` (data terbaru di atas).

### 3.2 Kata Kunci Pencarian Server-Side (`search`)
Query menggunakan pencocokan parsial `LIKE '%{keyword}%'` terhadap:
1. `registration_members.name` (Nama jamaah)
2. `registration_members.nik` (NIK)
3. `registration_members.no_kk` (No. KK)
4. `registration_members.no_passport` (No. Paspor)
5. `registration_members.birth_place` (Tempat lahir)
6. `users.phone` (Nomor WhatsApp melalui relasi `registration.user`)

### 3.3 Filter yang Benar-Benar Tersedia
Form filter berjalan otomatis saat pilihan diubah (`onchange="this.form.submit()"`) menggunakan method `GET`:

| Parameter | Label UI | Nilai Pilihan Aktual |
|---|---|---|
| `status` | **Status Booking** | `menunggu`, `terverifikasi`, `pembayaran`, `selesai`, `dibatalkan` (atau status pendaftaran spesifik via `whereHas('registration')`) |
| `doc_status` | **Status Dokumen** | `disetujui`, `menunggu_verifikasi`, `ditolak` |
| `relationship` | **Hubungan** | `diri_sendiri`, `suami`, `istri`, `anak`, `orang_tua`, `saudara` |

Tombol **Reset Filter** muncul ketika salah satu parameter (`search`, `status`, `doc_status`, `relationship`) aktif.

### 3.4 Pagination
Sistem membatasi hasil tampilan menjadi **15 baris per halaman** menggunakan:
```php
$jamaahMembers = $query->paginate(15)->withQueryString();
```
Seluruh kata kunci pencarian dan filter dipertahankan saat berpindah halaman.

### 3.5 Penanganan Hasil Ditemukan & Tidak Ditemukan
- **Ditemukan (`YA`):** Blade me-render `@forelse` dalam bentuk tabel (desktop/tablet) atau kartu (mobile) lengkap dengan pagination dan tombol **`Lihat Detail`** yang mengarah ke `route('admin.registrations.show', $reg->id)`.
- **Tidak ditemukan (`TIDAK`):** Blade me-render blok `@empty` dengan pesan:
  - Desktop: *"Tidak ada jamaah yang ditemukan — Coba gunakan kata kunci nama jamaah, NIK, No. Paspor, atau reset filter."*
  - Mobile: *"Tidak ada data jamaah yang sesuai kriteria pencarian."*

---

## 4. Pemetaan Alur Diagram Gambar 3.9

**Pool:** `Proses Pencarian Data Jamaah`  
**Lane (2):** `Admin` dan `Sistem Zein Tour`

| No | Lane | Jenis Elemen | Nama Aktivitas / Kondisi | Dasar Kode |
|---|---|---|---|---|
| 1 | Admin | Start Event | Mulai | — (1 Start Event) |
| 2 | Admin | User Task | Mengakses Website & Menu Data Jamaah | `GET /admin/jamaah` |
| 3 | Sistem Zein Tour | Service Task | Memeriksa Autentikasi & Hak Akses Admin | `AdminMiddleware` (`isAdmin() && is_active`) |
| 4 | Sistem Zein Tour | Exclusive Gateway | Akses admin valid? | Cabang `YA` / `TIDAK` |
| 5 | Sistem Zein Tour | Service Task | Mengalihkan ke Login & Pesan Akses Ditolak | Redirect `/login` (`with('error', ...)`) |
| 6 | Sistem Zein Tour | Service Task | Mengambil Daftar Jamaah (`registration_members`) | `Admin\JamaahController::index()` |
| 7 | Admin | User Task | Memasukkan Kata Kunci atau Memilih Filter | Form `search`, `status`, `doc_status`, `relationship` |
| 8 | Admin | User Task | Menjalankan Pencarian Data Jamaah | Submit `GET /admin/jamaah` |
| 9 | Sistem Zein Tour | Service Task | Memproses Query Pencarian & Filter | `LIKE` pada 6 kolom + 3 filter + `paginate(15)` |
| 10 | Sistem Zein Tour | Exclusive Gateway | Apakah data jamaah ditemukan? | Cabang `YA` / `TIDAK` |
| 11 | Sistem Zein Tour | Service Task | Menampilkan Hasil & Pagination (15/hal) | Blade `@forelse` + `links()` |
| 12 | Admin | User Task | Memeriksa Hasil & Memilih Lihat Detail | Klik tombol `Lihat Detail` |
| 13 | Sistem Zein Tour | Service Task | Menampilkan Detail Pendaftaran Jamaah | `GET /admin/registrations/{registration}` |
| 14 | Sistem Zein Tour | Service Task | Menampilkan Pesan Data Tidak Ditemukan | Blade `@empty` |
| 15 | Sistem Zein Tour | Exclusive Gateway | *(Gateway penggabung hasil)* | Menggabungkan jalur *data ditemukan* dan *tidak ditemukan* |
| 16 | Sistem Zein Tour | Exclusive Gateway | *(Gateway penggabung akhir)* | Menggabungkan hasil pencarian dan *akses ditolak* |
| 17 | Sistem Zein Tour | End Event | Selesai | — (1 End Event) |

---

## 5. Catatan Validasi

1. **Kepatuhan BPMN 2.0:**
   - Jumlah Start Event: **1**
   - Jumlah End Event: **1**
   - Jumlah Lane: **2** (`Admin`, `Sistem Zein Tour`)
   - Label gateway percabangan: **`YA`** dan **`TIDAK`**
   - Seluruh aliran antar-lane menggunakan **Sequence Flow**.
   - Tidak ada garis yang berpotongan dan tidak ada aktivitas yang berdiri sendiri.
2. **Catatan Akun Jamaah Legacy (`/admin/users`):**
   - Di repositori masih terdapat `Admin\UserController::index()` (`/admin/users`) untuk manajemen akun login jamaah. Namun sesuai komentar eksplisit pada `routes/web.php`, sumber data manajemen jamaah terpusat adalah **`/admin/jamaah`** (`registration_members`), sehingga Gambar 3.9 merujuk langsung ke fitur tersebut.
3. **Ketiadaan Fitur Edit Biodata pada `Admin\JamaahController`:**
   - Controller ini hanya memiliki method `index()` (baca & cari). Tombol aksi langsung membuka detail pendaftaran di `Admin\RegistrationController::show()`.
