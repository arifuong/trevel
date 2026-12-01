# Role dan Alur Kerja

Dokumen ini menjelaskan batas tugas serta jalur utama aplikasi untuk Admin, Agen, dan Jamaah.

## Alur pendaftaran

1. Pengunjung melihat paket aktif di website.
2. Jamaah masuk atau membuat akun, lalu mengirim pendaftaran dan dokumen miliknya.
3. Admin atau Agen dapat mendaftarkan jamaah melalui formulir manual. Pendaftaran disimpan dengan pencatat (`created_by`) yang sesuai.
4. Dokumen yang dimasukkan Admin dapat langsung ditandai terverifikasi. Dokumen yang dimasukkan Agen menunggu pemeriksaan Admin.
5. Jamaah atau Agen mengirim bukti DP/pelunasan. Admin memverifikasi pembayaran.
6. Admin mengelola kelengkapan keberangkatan, pengajuan pembatalan, dan penyelesaian pendaftaran.

## Hak akses per role

| Role | Area | Tugas utama | Batas data/aksi |
|---|---|---|---|
| Admin | `/admin/*` | Mengelola paket, varian, hotel, maskapai, peserta, akun, pendaftaran, dokumen, pembayaran, pembatalan, laporan, galeri, dan pengaturan sistem. Dapat membuat pendaftaran manual. | Dapat mengelola seluruh pendaftaran dan melakukan verifikasi. |
| Agen | `/agen/*` | Membuat pendaftaran manual, melihat booking miliknya, mengirim dokumen/bukti pembayaran, mengajukan pembatalan, dan mengatur akun. | Hanya dapat mengakses booking yang dibuatnya; tidak dapat memverifikasi pembayaran atau dokumen. |
| Jamaah | `/jamaah/*` | Mengelola pendaftaran sendiri, status dan riwayat, dokumen, pembayaran, pembatalan, serta profil. | Hanya dapat mengakses pendaftaran yang terhubung ke akun sendiri. |

## Jalur masuk

- Admin dan Agen menggunakan `/admin/login`; Agen diarahkan ke `/agen/bookings`, Admin ke `/admin/dashboard`.
- Jamaah menggunakan `/login` atau `/daftar` dan diarahkan ke `/jamaah/dashboard`.
- `/admin/agen/*` dialihkan ke URL Agen yang baru untuk mempertahankan tautan lama.

## Aturan data penting

- `registrations.created_by` menentukan booking yang muncul di area Agen.
- `RegistrationPolicy` membatasi tampilan booking, unggah dokumen, pembayaran, dan pembatalan berdasarkan role serta kepemilikan.
- Seeder standar hanya membuat akun demo jamaah bila belum ada. Menjalankan `db:seed` tidak boleh menghapus akun atau pendaftaran jamaah yang sudah ada.

## Catatan role tambahan

Model juga mengenali `super_admin` sebagai role admin tingkat lanjut. Jika role ini dipakai, hak akses dan pengelolaannya perlu ditetapkan secara eksplisit sebelum menambahnya ke antarmuka pengguna.
