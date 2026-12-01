# Penerapan PRD Pendaftaran Umrah

Dokumen ini mencatat pemetaan PRD versi 1.0 terhadap aplikasi setelah implementasi 30 November 2026. PRD masih berstatus draft; keputusan bisnis di bagian terakhir harus disetujui pemilik produk sebelum aturan komisi dan kuota dipastikan.

## Sudah tersedia di aplikasi

- Empat jenis role dasar: `super_admin`, `admin`, `agen`, dan `jamaah`. Akun Super Admin tetap perlu disiapkan melalui proses internal yang aman.
- Pendaftaran jamaah mandiri dan manual oleh Admin/Agen, termasuk rombongan, paket/varian, unggahan dokumen, verifikasi, cicilan, pembayaran tunai/transfer manual, kuitansi, laporan, manifest, dan proses keberangkatan yang sudah ada di aplikasi.
- Akun agen hanya dapat dibuat Admin atau Super Admin dari menu Kelola Akun. Akun yang dibuat langsung aktif dan mendapat kode agen.
- Kode agen dapat dibagikan sebagai `/daftar?ref=KODE`. Pendaftaran mandiri yang memakai kode valid disimpan sebagai sumber Agen dan booking tersebut masuk ke daftar agen terkait.
- Pendaftaran manual Admin mencatat sumber walk-in, WhatsApp, atau telepon, serta dapat mengatribusikan pendaftaran kepada agen aktif. Data mencatat admin penginput secara terpisah dari agen pemilik referral/komisi. Pendaftaran manual Agen juga tercatat kepada agen yang membuatnya.
- Pemeriksaan NIK dan paspor mencegah identitas yang sama membuat pendaftaran aktif kedua untuk paket/varian yang sama.
- Login Jamaah dan Admin/Agen menerima email atau nomor WhatsApp. Reset password lewat email disediakan; POST login dan reset dibatasi 5 percobaan per menit.
- Pembayaran offline Admin dapat dicatat sebagai tunai (tanpa file bukti) atau transfer (bukti wajib). Kuitansi sistem tetap dibuat.
- Aturan komisi per paket dapat diatur Super Admin sebagai nominal atau persentase. Sistem membuat komisi perkiraan untuk booking agen; komisi menjadi disetujui setelah tagihan lunas, lalu Admin mencatat pencairan. Nominal tidak diisi otomatis sebelum aturan ditetapkan.
- Audit log dapat dilihat Super Admin dan mencatat pembuatan pendaftaran/akun, validasi agen, pencatatan/verifikasi pembayaran, serta perubahan pengaturan DP.
- `db:seed` tidak lagi menghapus data akun jamaah dan pendaftaran yang sudah ada.

## Perlu keputusan atau tahap lanjutan

1. **Komisi:** tetapkan nominal/persentase dan syarat pencairan per paket. Aturan disimpan per paket (belum per varian); aplikasi menyetujui setelah tagihan lunas dan Admin mencatat pencairan.
2. **Kuota:** aplikasi menghitung kursi berdasarkan pendaftaran aktif. PRD masih meminta keputusan apakah kursi ditahan saat daftar atau baru saat DP terverifikasi; pemodelan jadwal keberangkatan terpisah dari paket/varian juga perlu dipastikan.
3. **Pembatalan/refund:** aplikasi sudah memiliki alur pembatalan, namun aturan biaya yang berjalan perlu disetujui pemilik produk agar sesuai kebijakan resmi perusahaan.
4. **Notifikasi:** alur WhatsApp yang sudah ada memakai integrasi proyek saat ini. Gateway, biaya, template, dan penerima untuk pendaftaran agen, status dokumen, jatuh tempo, dan e-ticket perlu dikonfigurasi dan dilengkapi. Email reset memerlukan mail transport yang valid di hosting.
5. **Akun offline:** sistem membuat akun jamaah untuk pendaftaran manual, tetapi tautan buat password otomatis via WhatsApp perlu disambungkan ke gateway yang dipilih.
6. **Jadwal/keberangkatan:** paket memiliki varian, tanggal, dan kuota yang sudah dipakai alur saat ini; bila satu paket perlu memiliki banyak tanggal berangkat sekaligus, diperlukan entitas jadwal keberangkatan khusus.
7. **Privasi dan hosting:** sebelum rilis publik, pastikan HTTPS, dokumen pribadi tidak dapat diakses lewat URL publik, kebijakan persetujuan/retensi data, backup, serta konfigurasi email dan WhatsApp produksi.
8. **Pemisahan tugas keuangan:** Admin Pendaftaran dan Admin Keuangan belum dipisahkan; persetujuan pembayaran masih dilakukan oleh role Admin yang sama.
9. **Audit:** layar audit tersedia dan aksi inti dicatat; cakupan audit semua perubahan data jamaah, status visa/e-ticket, dan perubahan akses perlu diperluas sebelum audit kepatuhan penuh.
10. **Integrasi eksternal:** ekspor dan integrasi Siskopatuh serta OTP WhatsApp belum dikerjakan.
