# Analisis Biaya dan Harga Jual Sistem Zein Tour

**Tanggal audit dan pengecekan harga:** 17 Desember 2026  
**Sumber audit:** working tree lokal di proyek Zein Tour dan branch GitHub main, arifuong/trevel  
**Tujuan:** estimasi harga jual implementasi sistem, infrastruktur tahunan, dokumentasi, pelatihan, dan maintenance.

> Estimasi ini adalah harga proyek khusus, bukan valuasi perusahaan atau nilai pendapatan berulang. Harga vendor dan biaya kerja dipisahkan; pajak, migrasi data besar, perjalanan, gateway, serta fitur yang belum ada tidak dianggap sudah termasuk.

## 1. Executive Summary

Zein Tour adalah aplikasi operasional penyelenggara Umrah/Haji Khusus dengan website publik dan portal Jamaah, Agen, Admin, serta Super Admin. Source code berisi **175 route, 37 controller, 24 model, 17 service, 68 migration, 119 view Blade, dan 69 berkas source test**. Ini adalah sistem informasi multi-role dengan beberapa alur bisnis dan dokumen sensitif, bukan website profil sederhana.

**Harga jual yang direkomendasikan: Rp381.000.000** untuk ruang lingkup Standard sebelum biaya operasional tahunan dan pajak. Cakupannya meliputi penyelesaian fungsi yang ada, hardening penyimpanan dokumen, dokumentasi, implementasi, dan pelatihan. Perkiraan durasi Standard adalah **14–18 minggu kalender** dengan tim kecil dan UAT klien tepat waktu.

| Skenario | Harga proyek sekali bayar | Operasional tahun pertama* | Tahun pertama + maintenance | Tahun kedua dan berikutnya** |
|---|---:|---:|---:|---:|
| Minimum | Rp255.000.000 | Rp5.390.000 | Rp278.390.000 | Rp23.390.000/tahun |
| **Standard — disarankan** | **Rp381.000.000** | **Rp8.450.000** | **Rp425.450.000** | **Rp44.450.000/tahun** |
| Premium | Rp578.000.000 | Rp18.870.000 | Rp668.870.000 | Rp90.870.000/tahun |

\* Tanpa maintenance.  
\** Jika kontrak maintenance Basic/Standard/Premium diteruskan. Harga vendor dan kurs dapat berubah.

**Temuan utama untuk kesiapan produksi:** dokumen KTP/KK dan berkas jamaah disimpan pada disk public, sementara endpoint pratinjaunya dilindungi otorisasi. Bila URL storage public aktif, berkas berpotensi diakses langsung tanpa melewati endpoint tersebut. Selain itu, kontainer Laravel tidak menjalankan sidecar Node Better Auth; service Node harus dideploy terpisah. Risiko ini memengaruhi rancangan hosting dan tidak mendukung penggunaan paket Shared Hosting murah sebagai baseline produksi.

## 2. Profil dan Analisis Sistem

| Area | Temuan dari source code |
|---|---|
| Nama dan tujuan | Sistem PT. Zein Internasional/Zeintour untuk katalog Umrah/Haji, pendaftaran, dokumen, pembayaran, operasional perjalanan, dan pelaporan. |
| Backend | PHP 8.3+ dan Laravel Framework 13.17+; Docker runtime memakai FrankenPHP/PHP 8.4. |
| Frontend | Blade, Tailwind CSS 4, Alpine.js 3, Vite 8, GSAP, dan Tesseract.js untuk OCR di browser. |
| Authentication | Node.js 20+, Better Auth 1.7.x, Express 5, MySQL2. Google OAuth mengambil kredensial dari environment. |
| Database | Konfigurasi lokal menggunakan MySQL. Laravel dan Better Auth memakai database yang sama dengan tabel auth terpisah. Skema ditelaah dari migration; tidak ada dump database produksi yang diberikan. |
| File/PDF | DomPDF untuk PDF, Intervention Image untuk optimasi gambar, disk Laravel local/public/S3-compatible. |
| Arsitektur | Laravel server-rendered dengan sidecar authentication Node, MySQL, dan file storage. Pemisahan service/database untuk produksi belum dibuktikan dari file deployment. |
| Deployment | Ada Dockerfile produksi bernama Dockerfile.vercel, Caddyfile, dan entrypoint. Dockerfile menjalankan FrankenPHP Laravel, bukan proses Node auth-server. Tidak ditemukan docker-compose atau pipeline rilis otomatis dalam snapshot. |
| Dokumentasi | Ada PRD, pemetaan implementasi, dan dokumentasi role/flow. README utama masih template Laravel; belum ditemukan manual pengguna lengkap, SRS rinci, runbook backup/restore, atau laporan UAT formal. |

Remote GitHub main terkonfigurasi dan commit HEAD saat diperiksa sama dengan commit HEAD lokal. Namun working tree memiliki perubahan lokal belum di-commit, sehingga perubahan tersebut belum menjadi bagian dari commit GitHub yang sama.

## 3. Analisis Fitur dan Kompleksitas

### Modul yang ditemukan

1. Website publik: landing, profil, legalitas, katalog/detail paket, galeri, dan kontak.
2. Registrasi akun, login email/WhatsApp, reset password, dan Google OAuth.
3. Portal Jamaah: dashboard, profil, pendaftaran, status, riwayat, dokumen, pembayaran, dan pembatalan.
4. Portal Agen: booking, pendaftaran manual, pengiriman dokumen/bukti pembayaran, pembatalan, dan pengaturan akun.
5. Portal Admin/Super Admin: dashboard, jamaah/akun, paket dan varian, harga, hotel, maskapai, galeri, dan pengaturan.
6. Verifikasi dokumen/pendaftaran, pembayaran manual, pembatalan, dan penyelesaian keberangkatan.
7. Invoice/kuitansi PDF serta laporan dan ekspor.
8. OCR dokumen identitas, audit log, kuota, atribusi pendaftaran, validasi identitas, dan generator data dummy.

### Role dan hak akses

| Role | Kewenangan utama yang terpetakan |
|---|---|
| Super Admin | Hak Admin dan pengaturan tingkat sistem. |
| Admin | Operasional pendaftaran, verifikasi, data paket, laporan, galeri, dan pengaturan. |
| Agen | Membuat pendaftaran dan mengelola booking miliknya; tidak memverifikasi pembayaran/dokumen. |
| Jamaah | Mengelola pendaftaran, dokumen, pembayaran, riwayat, dan profil sendiri. |

### Kondisi implementasi dan batas scope

Route/controller/view menunjukkan modul telah dibuat, tetapi tidak membuktikan bahwa semua alur lulus UAT atau siap menerima beban produksi. Dokumen proyek sendiri menyebut pekerjaan lanjutan: Siskopatuh, OTP dan gateway WhatsApp, kebijakan notifikasi, keputusan kuota/refund, pemisahan tugas keuangan, serta perluasan audit.

Tidak ditemukan integrasi aktif payment gateway online, Siskopatuh, atau provider WhatsApp resmi. Pembayaran yang tampak di aplikasi bersifat tunai/transfer manual dan upload bukti. Tombol WhatsApp membuka aplikasi/link WhatsApp; service notifikasi WhatsApp yang ditemukan hanya menulis log dummy. Konfigurasi lokal memakai MAIL_MAILER=log, sehingga pengiriman reset email di produksi belum terbukti.

Ada perbedaan dokumentasi: docs/prd-implementation.md masih membahas komisi Agen, sedangkan repository memuat migration yang menghapus tabel komisi dan source aplikasi yang diperiksa tidak memuat modul komisi aktif. Perbedaan ini perlu diselesaikan sebelum membuat klausul kontrak.

## 4. Rincian Biaya Pengembangan

Estimasi berikut adalah tenaga kerja Standard. Tarif adalah tarif proyek campuran per jam, bukan gaji orang tertentu. Volume diasumsikan dari kompleksitas alur dan scope yang stabil.

| No. | Komponen | Deskripsi | Volume | Harga satuan | Subtotal |
|---:|---|---|---:|---:|---:|
| 1 | Analisis kebutuhan | Requirement, alur bisnis, kriteria penerimaan, gap PRD | 60 jam | Rp200.000 | Rp12.000.000 |
| 2 | Arsitektur dan database | Arsitektur, ERD, use case/activity, batas akses | 70 jam | Rp220.000 | Rp15.400.000 |
| 3 | UI/UX | Alur dan sistem desain website serta empat role | 100 jam | Rp180.000 | Rp18.000.000 |
| 4 | Backend | Pendaftaran, status, pembayaran, dokumen, paket, laporan, admin | 390 jam | Rp190.000 | Rp74.100.000 |
| 5 | Frontend | Landing, portal, form, dashboard, responsif/mobile | 330 jam | Rp170.000 | Rp56.100.000 |
| 6 | Auth dan integrasi | Better Auth, Google OAuth, email reset, OCR, PDF | 100 jam | Rp210.000 | Rp21.000.000 |
| 7 | Keamanan dan proteksi data | RBAC, validasi, private document storage, hardening | 75 jam | Rp220.000 | Rp16.500.000 |
| 8 | QA dan UAT | Skenario role, regresi, mobile/browser, tindak lanjut UAT | 170 jam | Rp150.000 | Rp25.500.000 |
| 9 | Deployment dan performa | Konfigurasi, observability dasar, tuning | 70 jam | Rp200.000 | Rp14.000.000 |
| 10 | Manajemen proyek | Perencanaan, koordinasi, review, kendali scope | 75 jam | Rp180.000 | Rp13.500.000 |
|  | **Subtotal pengembangan** |  | **1.440 jam** |  | **Rp266.100.000** |

Implementasi, dokumentasi, dan pelatihan Standard tercantum terpisah pada bagian 8–10. Implementasi mengasumsikan Better Auth di-deploy sebagai service Node terpisah.

## 5. Rincian Hosting dan Domain

### Perbandingan hosting

| Opsi | Harga vendor yang dicek | Spesifikasi yang dipublikasikan | Penilaian |
|---|---:|---|---|
| Shared Hosting Rumahweb Large | Promo Rp49.900/bulan; harga list yang ditampilkan Rp140.000/bulan. Promo tahun pertama. | 2 core, 3 GB RAM (2 GB terjamin), SSH, Node.js, weekly offshore backup. | Cocok untuk uji/demo. Pastikan vendor menjamin Node process persisten, cukup storage, dan privasi dokumen sebelum produksi. |
| Rumahweb VPS L | Rp245.000/bulan; Rp2.940.000/tahun | 2 vCPU, 4 GB RAM, 80 GB SSD | Baseline minimum untuk beban rendah; pantau resource Laravel, MySQL, dan Node yang berbagi host. |
| **Rumahweb VPS XL** | **Rp500.000/bulan; Rp6.000.000/tahun** | **4 vCPU, 8 GB RAM, 160 GB SSD** | Baseline Standard untuk satu host produksi dan trafik awal rendah-menengah. Ukur beban aktual; pisahkan DB jika kapasitas/keandalan naik. |
| AWS Lightsail Linux 4 GB | USD24/bulan ≈ Rp442.008/bulan; Rp5.304.096/tahun | 2 vCPU, 4 GB RAM, 80 GB SSD | Alternatif cloud server, belum termasuk domain, storage object, email, dan layanan terpisah. |
| Google Compute Engine e2-standard-2 | USD0,06701142/jam; asumsi 730 jam ≈ Rp900.929/bulan atau Rp10.811.148/tahun | 2 vCPU, 8 GiB RAM | Compute saja; disk, IP, egress, backup, dan pajak menambah tagihan. Perlu kalkulator vendor untuk konfigurasi akhir. |

Harga dan resource adalah snapshot halaman resmi saat pengecekan. Shared hosting menampilkan harga promo/list yang dapat berubah dan tidak otomatis cocok untuk menjalankan Better Auth persisten.

### Domain dan layanan pendukung

| Item | Anggaran | Catatan |
|---|---:|---|
| .com | sekitar Rp201.000/tahun untuk renewal | Harga registrasi/promo awal bisa berbeda. Anggaran memakai renewal. |
| .id | sekitar Rp219.000/tahun | Periksa ketersediaan nama dan syarat registrar. |
| .co.id | sekitar Rp300.000/tahun | Pilihan perusahaan; registrar meminta dokumen badan usaha. Dipakai pada perhitungan paket. |
| SSL | Rp0 | Hosting yang diteliti menyertakan SSL Let's Encrypt; pastikan HTTPS dan perpanjangan otomatis. |
| DNS/CDN Cloudflare Free | Rp0 | Baseline; konfigurasi cache dan aturan keamanan tetap harus disiapkan. |
| Cloudflare Pro | USD25/bulan ≈ Rp5.525.100/tahun | Opsi Premium. |
| Google Workspace Starter | USD7/pengguna/bulan pada komitmen tahunan. Satu pengguna ≈ Rp1.547.028/tahun | Konversi memakai BI JISDOR 16 Desember 2026. Email transaksional dapat memerlukan relay/provider tambahan. |

## 6. Rincian Backup dan Infrastruktur

Konfigurasi menyediakan disk S3-compatible, tetapi filesystem default lokal. Baseline memakai object storage offsite untuk backup terenkripsi. Cloudflare R2 memperlihatkan 10 GB free tier dan tarif Standard USD0,0185/GB-bulan untuk pelanggan baru mulai 1 Januari 2027. Untuk total 100 GB, 90 GB berbayar setara sekitar Rp30.664/bulan atau Rp367.972/tahun sebelum operasi request. Anggaran proyek memakai Rp600.000/tahun agar ada ruang untuk request kecil dan pembulatan; lebih banyak berkas/retensi menaikkan biaya.

| Data | Jadwal awal | Retensi awal | Tujuan |
|---|---|---|---|
| MySQL | Dump terenkripsi tiap malam dan sebelum deploy/migrasi | 30 harian + 12 bulanan | Pulihkan transaksi/pendaftaran dan audit. |
| Dokumen jamaah/bukti pembayaran | Incremental harian atau versioning object storage | 30 hari; arsip mengikuti kebijakan privasi | Pulihkan upload yang hilang/tertimpa. Jangan gunakan URL publik untuk identitas. |
| Source code/config | Git remote private saat release; backup config terpisah tanpa secret plain-text | Tiap release + bulanan | Pemulihan kode dan server. Simpan secret di secret manager/variable platform. |
| Uji pemulihan | Restore DB dan sampel file tiap kuartal | Catat hasil/durasi | Membuktikan backup dapat dipulihkan. |

Anggaran operasi Standard: VPS XL Rp6.000.000 + domain .co.id Rp300.000 + backup Rp600.000 + 1 Workspace Starter Rp1.547.028 = **Rp8.447.028/tahun**, dibulatkan **Rp8.450.000/tahun**. Cloudflare Free, SSL, dan monitoring UptimeRobot Free dianggarkan Rp0. Tidak termasuk gateway WhatsApp, email transaksional tambahan, cloud overage, atau migrasi dokumen historis besar.

Premium menganggarkan production Lightsail 4 GB, staging VPS L, Cloudflare Pro, UptimeRobot Solo, backup, domain, dan satu Workspace Starter: total sekitar **Rp18,87 juta/tahun**. Harga UptimeRobot Solo yang terlihat berkisar USD12–13/bulan; budget mengikuti USD12.

## 7. Rincian Maintenance

| Paket | Biaya | Kapasitas | Lingkup | Respons awal |
|---|---:|---:|---|---|
| Basic | Rp1.500.000/bulan; Rp18.000.000/tahun | 8 jam/bulan | Patch security/dependency bulanan, bug kecil, cek backup, bantuan jam kerja. | Maks. 2 hari kerja. |
| Standard | Rp3.000.000/bulan; Rp36.000.000/tahun | 20 jam/bulan | Semua Basic, monitoring/log, cek backup bulanan, restore test kuartalan, bantuan deploy minor. | P1 maks. 8 jam kerja; isu biasa maks. 1 hari kerja. |
| Premium | Rp6.000.000/bulan; Rp72.000.000/tahun | 40 jam/bulan | Semua Standard, review performa/kapasitas rutin, pemantauan lebih sering, restore test kuartalan, prioritas insiden. | P1 maks. 4 jam kerja. |

Respons memakai jam kerja Senin–Jumat 09.00–17.00 WIB kecuali kontrak menetapkan berbeda. Jam tak terpakai tidak menjadi fitur baru tak terbatas. On-call 24/7, perjalanan, biaya API, dan modul besar dikecualikan.

## 8. Rincian Dokumentasi

Standard menganggarkan **Rp13.500.000**: SRS/aturan bisnis Rp3 juta; diagram sistem, flow, ERD Rp2,1 juta; dokumentasi database/API/integrasi Rp2,1 juta; panduan instalasi/deploy/backup/recovery Rp2,1 juta; manual Admin/Agen/Jamaah Rp2,7 juta; laporan UAT/serah terima Rp1,5 juta. Minimum Rp8 juta untuk dokumen inti; Premium Rp24 juta untuk runbook dan dokumentasi per modul yang lebih lengkap.

Fitur belum aktif seperti Siskopatuh atau payment gateway tidak akan ditulis seolah sudah menjadi kemampuan produksi.

## 9. Rincian Pelatihan

| Paket | Biaya | Peserta/sesi | Materi |
|---|---:|---|---|
| Minimum | Rp3.000.000 | 1 sesi remote, maks. 8 orang | Operasi dasar, bahan ringkas, Q&A. |
| Standard | Rp6.000.000 | 2 sesi remote, maks. 10 orang/sesi | Admin/keuangan, Agen/operator, simulasi UAT, panduan, follow-up. |
| Premium | Rp10.000.000 | 4 sesi hybrid/onsite, maks. 12 orang/sesi | Admin/Super Admin, Agen, operasional dokumen/pembayaran, handover teknis. |

Transportasi/akomodasi luar Bandung Barat dan sesi tambahan dihitung terpisah.

## 10. Rincian Implementasi dan Timeline

| Tahap | Durasi Standard | Alokasi biaya langsung Standard | Hasil |
|---|---:|---:|---|
| Requirement/proses bisnis | 1–2 minggu | Rp12.000.000 | Scope, aturan, prioritas, kriteria penerimaan. |
| Arsitektur/database/UI/UX | 2–3 minggu | Rp33.400.000 | ERD, diagram, desain dan persetujuan alur. |
| Pengembangan aplikasi | 7–10 minggu | Rp130.200.000 | Backend/frontend sesuai scope, review per sprint. |
| Auth/integrasi/security | 2–4 minggu, paralel | Rp37.500.000 | Better Auth/OAuth, validasi, hardening role/file. |
| QA, regresi, UAT | 2–3 minggu | Rp25.500.000 | Skenario, daftar isu, perbaikan, persetujuan UAT. |
| Deploy/performa + setup produksi | 1–2 minggu | Rp22.000.000 | Laravel, service Node, DB/storage, monitoring dasar. |
| Dokumentasi & pelatihan | 1–2 minggu | Rp19.500.000 | Manual, runbook, dua sesi, handover. |
| Project management | Sepanjang proyek | Rp13.500.000 | Jadwal, koordinasi, review scope/risiko. |
|  | **Perkiraan langsung** | **Rp293.600.000** | **14–18 minggu kalender, beberapa tahap paralel.** |

Asumsi: tim kecil, narasumber klien tersedia mingguan, feedback UAT maksimal 3 hari kerja per siklus. Waktu menunggu keputusan klien/vendor memperpanjang timeline. Perubahan setelah sign-off menggunakan change request.

## 11. Analisis Risiko dan Mitigasi

| Risiko/temuan | Dampak | Mitigasi dan biaya indikatif |
|---|---|---|
| Dokumen identitas ada di public disk | URL storage dapat melewati controller yang memeriksa role bila public symlink/URL aktif. | Pindah ke private disk/object storage, signed URL singkat atau endpoint berotorisasi, uji anonim. Rp8–20 juta bila menjadi pekerjaan mandiri; hardening dasar telah dialokasikan di Standard. |
| File lokal pada container | File dapat hilang saat container diganti tanpa volume/object storage persisten. | Object storage private, lifecycle, backup dan restore drill. Setup terpisah Rp4–8 juta; storage vendor terpisah. |
| Better Auth tidak dijalankan oleh image Laravel | Login dapat gagal pada deployment yang hanya mengaktifkan Dockerfile Laravel. | Deploy Node sidecar terpisah, rahasia, URL, CORS/origin dan health check; setup dasar termasuk implementasi Standard. |
| MAIL_MAILER=log dan dummy WhatsApp | Reset/notifikasi tidak dikirim oleh provider produksi. | Pilih SMTP/transactional email serta gateway WhatsApp resmi; biaya vendor berdasarkan volume dan quotation. |
| Belum ada payment gateway online | Tidak ada pembayaran online/rekonsiliasi gateway pada scope yang terlihat. | Pilih provider dan integrasikan setelah proses refund/fee disetujui; estimasi awal Rp15–35 juta di luar biaya transaksi. |
| Belum ada bukti load test/pentest/restore | Kapasitas, RTO/RPO, dan keamanan belum terukur. | Load test Rp5–12 juta; pentest eksternal Rp15–35 juta; restore drill kuartalan masuk maintenance Standard/Premium. |
| Aturan kuota/refund/komisi berubah | Perubahan proses dapat memaksa revisi aplikasi/database. | Sign-off keputusan bisnis dan change request. Komisi tidak termasuk sampai dokumen/source diselaraskan. |
| OAuth/provider pihak ketiga berubah | Risiko redirect/config, downtime, dan perubahan kebijakan. | Uji credential/callback sebelum UAT, monitor layanan, sediakan login email/password. |
| Retensi/consent data pribadi belum dibuktikan | Risiko kepatuhan dan prosedur penanganan data. | Tentukan consent, lama simpan, pemusnahan aman, PIC akses, dan prosedur insiden sebelum go-live. |

Mitigasi yang sudah masuk ke biaya Standard tidak boleh ditagih ulang. Pentest eksternal, gateway, dan API usage adalah pekerjaan/biaya tambahan bila diminta.

## 12. Perbandingan Harga Penawaran

Biaya langsung, cadangan, dan laba/overhead dipisah agar mudah diperiksa dan tidak ada biaya dua kali.

| No. | Komponen | Deskripsi | Volume | Minimum | Standard | Premium |
|---:|---|---|---|---:|---:|---:|
| 1 | Pengembangan & hardening | Minimum fokus alur inti; Standard seluruh modul terpetakan; Premium reliability/security lebih tinggi | Harga proyek | Rp180.000.000 | Rp266.100.000 | Rp380.000.000 |
| 2 | Dokumentasi | Inti / seluruh manual dan runbook / dokumentasi operasi per modul | Harga proyek | Rp8.000.000 | Rp13.500.000 | Rp24.000.000 |
| 3 | Implementasi | Satu env sederhana / production Laravel+Node / production+staging | Harga proyek | Rp6.000.000 | Rp8.000.000 | Rp16.000.000 |
| 4 | Pelatihan | 1 / 2 / 4 sesi | Harga proyek | Rp3.000.000 | Rp6.000.000 | Rp10.000.000 |
|  | **Biaya langsung** |  |  | **Rp197.000.000** | **Rp293.600.000** | **Rp430.000.000** |
| 5 | Cadangan risiko | 8% / 10% / 12% biaya langsung | Persentase | Rp15.760.000 | Rp29.360.000 | Rp51.600.000 |
| 6 | Laba & overhead | Markup 20% / 18% / 20% atas direct + reserve | Persentase | Rp42.552.000 | Rp58.133.000 | Rp96.320.000 |
|  | **Harga hasil kalkulasi** | Sebelum pajak dan vendor berulang |  | **Rp255.312.000** | **Rp381.093.000** | **Rp577.920.000** |
|  | **Harga penawaran dibulatkan** |  |  | **Rp255.000.000** | **Rp381.000.000** | **Rp578.000.000** |

Minimum membatasi dokumen/UAT dan tidak mencakup integrasi baru. Standard mencakup semua modul yang ditemukan dan satu production environment. Premium menambah staging, security/observability dan pendampingan yang lebih luas. Pentest eksternal/payment gateway tetap opsional kecuali tertulis di kontrak.

Harga belum memasukkan pajak. Perlakuan pajak bergantung status penjual, jenis transaksi, dan kontrak; validasi dengan akuntan sebelum invoice. Hak kepemilikan source code/lisensi wajib dinyatakan pada kontrak.

## 13. Total Investasi Tahun Pertama

| Paket | Harga proyek | Infrastruktur tahun 1 | Tahun 1 tanpa maintenance | Maintenance | Tahun 1 dengan maintenance |
|---|---:|---:|---:|---:|---:|
| Minimum | Rp255.000.000 | Rp5.390.000 | Rp260.390.000 | Rp18.000.000 | **Rp278.390.000** |
| Standard | Rp381.000.000 | Rp8.450.000 | Rp389.450.000 | Rp36.000.000 | **Rp425.450.000** |
| Premium | Rp578.000.000 | Rp18.870.000 | Rp596.870.000 | Rp72.000.000 | **Rp668.870.000** |

Standard berarti kontrak implementasi Rp381 juta, sekitar Rp8,45 juta biaya vendor berulang, dan opsional Rp36 juta untuk satu tahun maintenance.

## 14. Estimasi Tahun Kedua dan Berikutnya

| Paket | Infrastruktur dan layanan vendor | Maintenance | Anggaran tahunan |
|---|---:|---:|---:|
| Minimum | Rp5.390.000 | Rp18.000.000 | **Rp23.390.000** |
| Standard | Rp8.450.000 | Rp36.000.000 | **Rp44.450.000** |
| Premium | Rp18.870.000 | Rp72.000.000 | **Rp90.870.000** |

Tanpa maintenance, biaya tahunan hanya layanan vendor; support selanjutnya ditawarkan per jam/insiden. Harga cloud dihitung dengan kurs saat audit dan dapat berubah.

## 15. Rekomendasi Harga Jual

Ajukan **Rp381.000.000 untuk paket Standard**. Sebutkan secara eksplisit bahwa ini adalah sistem informasi operasional multi-role, bukan hanya website company profile. Lampirkan modul, risiko storage, lingkungan Laravel + Node, definisi UAT, biaya vendor tahunan, dan batas maintenance.

Termin yang dapat ditawarkan: 30% saat kontrak, 30% setelah desain/arsitektur disetujui, 30% saat UAT, 10% setelah go-live/serah terima. Setiap perubahan scope memerlukan change request. Berikan garansi koreksi bug terbatas; perubahan aturan bisnis/fungsi baru tidak termasuk garansi.

## 16. Kesimpulan dan Strategi Penawaran

Harga yang dapat dipertanggungjawabkan dari audit source saat ini adalah **Rp255 juta Minimum, Rp381 juta Standard, atau Rp578 juta Premium**, sebelum pajak. Rekomendasi utama adalah Standard. Anggaran operasional Standard sekitar **Rp8,45 juta per tahun**, dan jika klien ingin SLA/patch/backup review, tambah **Rp36 juta per tahun** maintenance.

Sebelum kontrak, sepakati aturan refund/kuota/komisi, penyedia email dan WhatsApp, kebutuhan payment gateway, target trafik/retensi/RTO-RPO, serta pemilik source code. Go-live harus mensyaratkan dokumen pada private storage, backup offsite yang berhasil diuji, deployment service Better Auth, email produksi, dan UAT semua role.

### Asumsi dan batas audit

- Harga vendor dicek 17 Desember 2026 di halaman resmi yang ditautkan; promo, renewal, kurs dan pajak dapat berubah.
- Kurs konversi: JISDOR BI 16 Desember 2026, Rp18.417/USD.
- Jumlah pengguna aktif, trafik, volume upload, SLA, dan jadwal klien belum diberikan; spesifikasi server adalah baseline estimasi yang harus dikonfirmasi dengan monitoring/load test.
- Database ditinjau dari konfigurasi dan migration source; isi data pribadi/live tidak dibaca.
- Tidak dilakukan penetration test, load test, restore drill, atau menjalankan test suite. Repository memiliki 69 source test files, tetapi jumlah itu bukan bukti kelulusan.
- Scope hanya fitur yang tampak di working tree. Siskopatuh, payment gateway, OTP, WhatsApp API resmi, migrasi historis besar, pentest eksternal, pajak dan onsite travel tidak termasuk kecuali dinegosiasikan.

## Sumber harga vendor dan kurs

- [Rumahweb Shared Hosting](https://www.rumahweb.com/hosting-murah/) — harga dan fitur hosting yang ditampilkan.
- [Rumahweb VPS](https://www.rumahweb.com/vps-murah/) — spesifikasi dan harga VPS.
- [Rumahweb domain](https://www.rumahweb.com/domain-murah/) dan [biaya renewal domain](https://blog.rumahweb.com/cara-perpanjang-domain/) — ekstensi dan perpanjangan.
- [AWS Lightsail bundles](https://docs.aws.amazon.com/lightsail/latest/userguide/amazon-lightsail-bundles.html) — Linux 2 vCPU/4 GB/80 GB.
- [Google Compute Engine pricing](https://cloud.google.com/products/compute/pricing/general-purpose) — harga E2.
- [Cloudflare R2 pricing](https://developers.cloudflare.com/r2/pricing/) — free tier, storage, egress.
- [Cloudflare plans](https://www.cloudflare.com/plans/) — Free/Pro.
- [Google Workspace billing plans](https://knowledge.workspace.google.com/admin/billing/compare-flexible-and-annual-fixed-term-payment-plans?hl=id) — harga Starter dengan komitmen tahunan.
- [UptimeRobot pricing](https://uptimerobot.com/pricing/) — Free dan Solo.
- [Bank Indonesia JISDOR](https://www.bi.go.id/id/statistik/informasi-kurs/jisdor/default.aspx) — kurs referensi.

