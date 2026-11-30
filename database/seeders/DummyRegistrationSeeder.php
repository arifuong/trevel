<?php

namespace Database\Seeders;

use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Models\User;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DummyRegistrationSeeder extends Seeder
{
    /**
     * Jalankan seeder untuk mengisi data dummy pendaftaran realistis.
     */
    public function run(): void
    {
        // 1. Guard Lingkungan: Dilarang keras berjalan di production
        if (app()->environment('production')) {
            $this->command->error('❌ DummyRegistrationSeeder DILARANG dijalankan di lingkungan production!');
            return;
        }

        $this->command->info('🚀 Memulai seeding data pendaftaran dummy realistis...');

        // 2. Ambil paket yang sudah ada di database (JANGAN buat baru)
        $packages = Package::with(['variants.prices'])->get();
        if ($packages->isEmpty()) {
            $this->command->error('❌ Tidak ditemukan paket di database. Pastikan MasterTravelSeeder telah dijalankan terlebih dahulu.');
            return;
        }

        $variants = PackageVariant::with(['package', 'prices'])
            ->where('status', 'aktif')
            ->orderBy('id')
            ->get();

        if ($variants->isEmpty()) {
            $this->command->error('❌ Tidak ditemukan varian paket aktif di database.');
            return;
        }

        // 3. Pastikan User Admin & Agen tersedia
        $admin = User::where('role', 'admin')->first()
            ?? User::where('email', 'admin@zeintour.com')->first();

        if (!$admin) {
            $admin = User::create([
                'name' => 'Administrator Zein Tour',
                'email' => 'admin@zeintour.com',
                'phone' => '6281234567890',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
        }

        $agen = User::where('role', 'agen')->first();
        if (!$agen) {
            $agen = User::create([
                'name' => 'Agen Demo Zein Tour',
                'email' => 'agen@zeintour.com',
                'phone' => '6281234000001',
                'password' => Hash::make('agen123'),
                'role' => 'agen',
                'is_active' => true,
                'email_verified_at' => now(),
            ]);
            $this->command->info('   + User Agen baru berhasil dibuat (agen@zeintour.com).');
        }

        // 4. Bersihkan data dummy sebelumnya secara idempotent (email domain @dummy-jamaah.test)
        $this->command->info('🧹 Membersihkan data dummy registrasi sebelumnya...');
        $previousDummyUsers = User::where('email', 'like', '%@dummy-jamaah.test')->get();
        foreach ($previousDummyUsers as $oldUser) {
            foreach ($oldUser->registrations as $oldReg) {
                $oldReg->cancellations()->delete();
                foreach ($oldReg->members as $oldMember) {
                    $oldMember->documents()->delete();
                    $oldMember->verificationHistories()->delete();
                    $oldMember->delete();
                }
                $oldReg->payments()->delete();
                $oldReg->invoice()?->delete();
                $oldReg->delete();
            }
            $oldUser->delete();
        }
        $this->command->info('   ✓ Data dummy lama berhasil dibersihkan.');

        // 5. Inisialisasi Faker Indonesia & Document Types
        $faker = Faker::create('id_ID');
        $docTypes = DocumentType::all()->keyBy('code');

        // Siapkan file dummy ringan di disk public
        $dummyFiles = $this->ensureDummyFiles();

        // 6. Matriks 14 Skenario Pendaftaran
        $scenarios = $this->getScenarioDefinitions($variants, $dummyFiles);

        DB::transaction(function () use ($scenarios, $admin, $agen, $faker, $docTypes) {
            $receiptCounter = 1;

            foreach ($scenarios as $index => $cfg) {
                $createdDate = Carbon::now()->subDays($cfg['days_ago'])->subHours(rand(1, 8));

                // A. Buat User PIC (Jamaah Pemesan)
                $picUser = User::create([
                    'name' => $cfg['pic_name'],
                    'email' => $cfg['pic_email'],
                    'phone' => $cfg['pic_phone'],
                    'password' => Hash::make('password123'),
                    'role' => 'jamaah',
                    'gender' => $cfg['pic_gender'],
                    'birth_place' => $cfg['pic_birth_place'],
                    'birth_date' => $cfg['pic_birth_date'],
                    'address' => $cfg['pic_address'],
                    'is_active' => true,
                    'email_verified_at' => $createdDate,
                    'created_at' => $createdDate,
                    'updated_at' => $createdDate,
                ]);

                // B. Tentukan Creator (Online = null, Admin, atau Agen)
                $createdBy = match ($cfg['source']) {
                    'admin' => $admin->id,
                    'agen' => $agen->id,
                    default => null,
                };

                // C. Buat Registration
                $registration = Registration::create([
                    'user_id' => $picUser->id,
                    'created_by' => $createdBy,
                    'package_id' => $cfg['variant']->package_id,
                    'package_variant_id' => $cfg['variant']->id,
                    'room_type' => $cfg['room_type'],
                    'status' => $cfg['status'],
                    'cancellation_status' => $cfg['cancellation_status'] ?? null,
                    'created_at' => $createdDate,
                    'updated_at' => $createdDate,
                ]);

                // D. Buat Anggota Jamaah (Members) & Berkas Dokumennya
                $createdMembers = [];
                foreach ($cfg['members'] as $mIndex => $mCfg) {
                    $memberCreatedDate = $createdDate->copy()->addMinutes($mIndex * 5);

                    $member = RegistrationMember::create([
                        'registration_id' => $registration->id,
                        'name' => $mCfg['name'],
                        'birth_place' => $mCfg['birth_place'],
                        'birth_date' => $mCfg['birth_date'],
                        'gender' => $mCfg['gender'],
                        'marital_status' => $mCfg['marital_status'],
                        'relationship' => $mCfg['relationship'],
                        'has_ktp' => $mCfg['has_ktp'],
                        'nik' => $mCfg['nik'],
                        'address' => $mCfg['address'],
                        'ktp_file' => $mCfg['ktp_file'] ?? null,
                        'no_kk' => $mCfg['no_kk'],
                        'kk_file' => $mCfg['kk_file'] ?? null,
                        'no_passport' => $mCfg['no_passport'] ?? null,
                        'passport_file' => $mCfg['passport_file'] ?? null,
                        'marriage_book_file' => $mCfg['marriage_book_file'] ?? null,
                        'birth_certificate_file' => $mCfg['birth_certificate_file'] ?? null,
                        'document_status' => $mCfg['document_status'],
                        'rejection_reason' => $mCfg['rejection_reason'] ?? null,
                        'verified_at' => $mCfg['verified_at'] ?? null,
                        'verified_by' => $mCfg['verified_by'] ?? null,
                        'rejected_at' => $mCfg['rejected_at'] ?? null,
                        'rejected_by' => $mCfg['rejected_by'] ?? null,
                        'created_at' => $memberCreatedDate,
                        'updated_at' => $memberCreatedDate,
                    ]);

                    $createdMembers[] = $member;

                    // Buat JamaahDocument untuk dokumen yang diunggah
                    if (!empty($mCfg['uploaded_docs'])) {
                        foreach ($mCfg['uploaded_docs'] as $docItem) {
                            $docType = $docTypes->get($docItem['code']);
                            if ($docType) {
                                JamaahDocument::create([
                                    'registration_member_id' => $member->id,
                                    'document_type_id' => $docType->id,
                                    'file_path' => $docItem['file_path'],
                                    'status' => $docItem['status'],
                                    'rejection_reason' => $docItem['rejection_reason'] ?? null,
                                    'verified_by' => in_array($docItem['status'], ['valid', 'disetujui']) ? $admin->id : null,
                                    'verified_at' => in_array($docItem['status'], ['valid', 'disetujui']) ? $memberCreatedDate->copy()->addHours(2) : null,
                                    'created_at' => $memberCreatedDate,
                                    'updated_at' => $memberCreatedDate,
                                ]);
                            }
                        }
                    }

                    // Buat Audit Log Verifikasi Dokumen
                    if ($member->document_status === RegistrationMember::DOC_STATUS_DISETUJUI) {
                        DocumentVerificationHistory::create([
                            'registration_member_id' => $member->id,
                            'status' => 'disetujui',
                            'reason' => 'Dokumen lengkap, jelas, dan sesuai dengan data kependudukan.',
                            'action_by' => $admin->id,
                            'created_at' => $member->verified_at ?? $memberCreatedDate->copy()->addHours(4),
                        ]);
                    } elseif ($member->document_status === RegistrationMember::DOC_STATUS_DITOLAK) {
                        DocumentVerificationHistory::create([
                            'registration_member_id' => $member->id,
                            'status' => 'ditolak',
                            'reason' => $member->rejection_reason,
                            'action_by' => $admin->id,
                            'created_at' => $member->rejected_at ?? $memberCreatedDate->copy()->addHours(2),
                        ]);
                    }
                }

                // E. Hitung Harga & Buat Invoice
                $totalPrice = $registration->calculateOfficialTotalPrice();
                if ($totalPrice <= 0) {
                    // Fallback jika varian belum terhitung
                    $pricePerPerson = (float) ($cfg['variant']->lowest_price ?: 35000000);
                    $totalPrice = $pricePerPerson * count($cfg['members']);
                }

                $dpPercentage = $registration->getDpPercentage();
                $dpAmount = (float) (round(($totalPrice * ($dpPercentage / 100)) / 1000) * 1000);

                // Tentukan total_paid berdasarkan konfigurasi skenario
                $totalPaid = 0.0;
                if (!empty($cfg['payments'])) {
                    foreach ($cfg['payments'] as $p) {
                        if ($p['status'] === Payment::STATUS_DISETUJUI) {
                            $totalPaid += (float) ($p['amount'] ?? $dpAmount);
                        }
                    }
                }

                $invoice = Invoice::create([
                    'registration_id' => $registration->id,
                    'total_price' => $totalPrice,
                    'total_paid' => $totalPaid,
                    'remaining_balance' => max(0, $totalPrice - $totalPaid),
                    'due_date' => $createdDate->copy()->addDays(30),
                    'created_at' => $createdDate,
                    'updated_at' => $createdDate,
                ]);

                // F. Buat Pembayaran (Payments)
                if (!empty($cfg['payments'])) {
                    foreach ($cfg['payments'] as $pCfg) {
                        $pDate = $createdDate->copy()->addDays($pCfg['day_offset'] ?? 1);
                        $receiptNo = null;

                        if ($pCfg['status'] === Payment::STATUS_DISETUJUI) {
                            $receiptYear = $pDate->format('Y');
                            $receiptNo = sprintf('KWT-%s-%05d', $receiptYear, $receiptCounter++);
                        }

                        Payment::create([
                            'registration_id' => $registration->id,
                            'type' => $pCfg['type'],
                            'amount' => $pCfg['amount'] ?? $dpAmount,
                            'proof_file' => $pCfg['proof_file'],
                            'status' => $pCfg['status'],
                            'receipt_number' => $receiptNo,
                            'rejection_reason' => $pCfg['rejection_reason'] ?? null,
                            'rejected_by' => $pCfg['status'] === Payment::STATUS_DITOLAK ? $admin->id : null,
                            'rejected_at' => $pCfg['status'] === Payment::STATUS_DITOLAK ? $pDate : null,
                            'verified_by' => $pCfg['status'] === Payment::STATUS_DISETUJUI ? $admin->id : null,
                            'verified_at' => $pCfg['status'] === Payment::STATUS_DISETUJUI ? $pDate : null,
                            'uploaded_by' => $createdBy ?: $picUser->id,
                            'created_at' => $pDate,
                            'updated_at' => $pDate,
                        ]);
                    }
                }

                // G. Buat Pengajuan Pembatalan / Refund jika ada pada skenario
                if (!empty($cfg['cancellation'])) {
                    $canCfg = $cfg['cancellation'];
                    $reqDate = $createdDate->copy()->addDays($canCfg['requested_day_offset'] ?? 2);

                    $feePercentage = $canCfg['fee_percentage'] ?? 2;
                    $feeAmount = ($feePercentage / 100) * $totalPrice;
                    $refundAmount = max(0, $totalPaid - $feeAmount);

                    RegistrationCancellation::create([
                        'registration_id' => $registration->id,
                        'registration_member_id' => null, // Pembatalan seluruh booking
                        'user_id' => $createdBy ?: $picUser->id,
                        'reason' => $canCfg['reason'],
                        'fee_amount' => $feeAmount,
                        'fee_percentage' => $feePercentage,
                        'refund_amount' => $refundAmount,
                        'category' => $canCfg['category'],
                        'status' => $canCfg['status'],
                        'requested_at' => $reqDate,
                        'processed_by' => $canCfg['status'] === RegistrationCancellation::STATUS_APPROVED ? $admin->id : null,
                        'processed_at' => $canCfg['status'] === RegistrationCancellation::STATUS_APPROVED ? $reqDate->copy()->addDays(1) : null,
                        'rejection_reason' => $canCfg['status'] === RegistrationCancellation::STATUS_REJECTED ? $canCfg['rejection_reason'] : null,
                        'rejected_by' => $canCfg['status'] === RegistrationCancellation::STATUS_REJECTED ? $admin->id : null,
                        'rejected_at' => $canCfg['status'] === RegistrationCancellation::STATUS_REJECTED ? $reqDate->copy()->addDays(1) : null,
                        'created_at' => $reqDate,
                        'updated_at' => $reqDate,
                    ]);
                }

                $this->command->info(sprintf(
                    '   [%02d/14] %s | %s | %s | %d Pax | %s',
                    $index + 1,
                    $registration->registration_number,
                    strtoupper($cfg['source']),
                    $cfg['status'],
                    count($cfg['members']),
                    $cfg['pic_name']
                ));
            }
        });

        // Bersihkan cache landing packages data
        \Illuminate\Support\Facades\Cache::forget('landing_packages_data');

        $this->command->info('✅ Selesai! Seluruh 14 data dummy pendaftaran berhasil dibuat secara lengkap & realistis.');
    }

    /**
     * Pastikan file dummy JPG & PDF berukuran ringan ada di storage disk public.
     * Menggunakan binary 1x1 JPEG dan single-page PDF valid.
     */
    protected function ensureDummyFiles(): array
    {
        $directories = [
            'documents/ktp',
            'documents/kk',
            'documents/paspor',
            'documents/buku_nikah',
            'documents/akta_lahir',
            'documents/ijazah',
            'documents/visa',
            'documents/vaksin_meningitis',
            'documents/pas_foto',
            'payments/dp',
            'payments/pelunasan',
        ];

        foreach ($directories as $dir) {
            $path = storage_path("app/public/{$dir}");
            if (!file_exists($path)) {
                mkdir($path, 0755, true);
            }
        }

        // Tiny valid JPEG bytes
        $tinyJpg = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');

        // Tiny valid PDF bytes
        $tinyPdf = "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 3 3]>>endobj\nxref\n0 4\n0000000000 65535 f\n0000000010 00000 n\n0000000053 00000 n\n0000000102 00000 n\ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n149\n%%EOF\n";

        // Tulis file sample jika belum ada
        $sampleJpgPath = storage_path('app/public/documents/sample-ktp.jpg');
        if (!file_exists($sampleJpgPath)) {
            file_put_contents($sampleJpgPath, $tinyJpg);
        }

        $samplePdfPath = storage_path('app/public/documents/sample-doc.pdf');
        if (!file_exists($samplePdfPath)) {
            file_put_contents($samplePdfPath, $tinyPdf);
        }

        $samplePaymentPath = storage_path('app/public/payments/sample-payment.jpg');
        if (!file_exists($samplePaymentPath)) {
            file_put_contents($samplePaymentPath, $tinyJpg);
        }

        return [
            'ktp' => 'documents/sample-ktp.jpg',
            'kk' => 'documents/sample-ktp.jpg',
            'passport' => 'documents/sample-ktp.jpg',
            'marriage_book' => 'documents/sample-ktp.jpg',
            'birth_cert' => 'documents/sample-ktp.jpg',
            'ijazah' => 'documents/sample-doc.pdf',
            'visa' => 'documents/sample-doc.pdf',
            'vaksin' => 'documents/sample-ktp.jpg',
            'pas_foto' => 'documents/sample-ktp.jpg',
            'payment' => 'payments/sample-payment.jpg',
        ];
    }

    /**
     * Konfigurasi matriks 14 skenario pendaftaran lengkap.
     */
    protected function getScenarioDefinitions($variants, array $files): array
    {
        $totalVariants = $variants->count();
        $getVar = fn($idx) => $variants[$idx % $totalVariants];

        return [
            // =========================================================================
            // 1. TAHAP 1: Menunggu Verifikasi Dokumen (Online, Multi 2 Pax: Suami & Istri)
            // Kasus: Istri ditolak karena foto KTP buram, suami pending verifikasi.
            // =========================================================================
            [
                'days_ago' => 2,
                'source' => 'online',
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'variant' => $getVar(0),
                'room_type' => 'double',
                'pic_name' => 'H. Ahmad Fauzi',
                'pic_email' => 'ahmad.fauzi@dummy-jamaah.test',
                'pic_phone' => '6281211110001',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Bandung',
                'pic_birth_date' => '1982-04-12',
                'pic_address' => 'Jl. Buah Batu No. 142, Kota Bandung, Jawa Barat',
                'members' => [
                    [
                        'name' => 'H. Ahmad Fauzi',
                        'birth_place' => 'Bandung',
                        'birth_date' => '1982-04-12',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3273121204820001',
                        'address' => 'Jl. Buah Batu No. 142, Kota Bandung, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3273120101010005',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B7123456',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'menunggu_verifikasi'],
                        ],
                    ],
                    [
                        'name' => 'Hj. Siti Rahmawati',
                        'birth_place' => 'Cimahi',
                        'birth_date' => '1985-08-20',
                        'gender' => 'perempuan',
                        'marital_status' => 'menikah',
                        'relationship' => 'istri',
                        'has_ktp' => true,
                        'nik' => '3273122008850002',
                        'address' => 'Jl. Buah Batu No. 142, Kota Bandung, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3273120101010005',
                        'kk_file' => $files['kk'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DITOLAK,
                        'rejection_reason' => 'Foto KTP buram dan silau terkena pantulan flash kamera di bagian NIK. Mohon unggah ulang foto asli KTP yang jelas dan tegak lurus.',
                        'rejected_at' => Carbon::now()->subDays(1),
                        'rejected_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'ditolak', 'rejection_reason' => 'Foto KTP buram dan silau terkena pantulan flash kamera di bagian NIK.'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'menunggu_verifikasi'],
                        ],
                    ],
                ],
                'payments' => [],
            ],

            // =========================================================================
            // 2. TAHAP 1: Menunggu Verifikasi Dokumen (Admin, 1 Pax: Tanpa KTP / Akta + Ijazah)
            // Kasus: has_ktp = false (anak/remaja belum KTP), mengunggah Akta Lahir & Ijazah.
            // =========================================================================
            [
                'days_ago' => 4,
                'source' => 'admin',
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'variant' => $getVar(1),
                'room_type' => 'quad',
                'pic_name' => 'Muhammad Dimas Prasetyo',
                'pic_email' => 'dimas.prasetyo@dummy-jamaah.test',
                'pic_phone' => '6281211110002',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Surabaya',
                'pic_birth_date' => '2008-02-14',
                'pic_address' => 'Jl. Rungkut Madya No. 88, Surabaya, Jawa Timur',
                'members' => [
                    [
                        'name' => 'Muhammad Dimas Prasetyo',
                        'birth_place' => 'Surabaya',
                        'birth_date' => '2008-02-14',
                        'gender' => 'laki-laki',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => false,
                        'nik' => '3578141402080003',
                        'address' => 'Jl. Rungkut Madya No. 88, Surabaya, Jawa Timur',
                        'ktp_file' => null,
                        'no_kk' => '3578140101010009',
                        'kk_file' => $files['kk'],
                        'birth_certificate_file' => $files['birth_cert'],
                        'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                        'uploaded_docs' => [
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'AKTA_LAHIR', 'file_path' => $files['birth_cert'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'IJAZAH', 'file_path' => $files['ijazah'], 'status' => 'menunggu_verifikasi'],
                        ],
                    ],
                ],
                'payments' => [],
            ],

            // =========================================================================
            // 3. TAHAP 2: Menunggu Pembayaran DP (Agen, 1 Pax)
            // Kasus: Dokumen awal telah disetujui Admin, belum ada pembayaran DP.
            // =========================================================================
            [
                'days_ago' => 8,
                'source' => 'agen',
                'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                'variant' => $getVar(2),
                'room_type' => 'quad',
                'pic_name' => 'Bambang Hermanto',
                'pic_email' => 'bambang.hermanto@dummy-jamaah.test',
                'pic_phone' => '6281211110003',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Semarang',
                'pic_birth_date' => '1976-11-05',
                'pic_address' => 'Jl. Pandanaran No. 56, Semarang, Jawa Tengah',
                'members' => [
                    [
                        'name' => 'Bambang Hermanto',
                        'birth_place' => 'Semarang',
                        'birth_date' => '1976-11-05',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3374010511760004',
                        'address' => 'Jl. Pandanaran No. 56, Semarang, Jawa Tengah',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3374010101010012',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(7),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [],
            ],

            // =========================================================================
            // 4. TAHAP 3: Menunggu Verifikasi DP (Online, 1 Pax)
            // Kasus: Bukti transfer DP telah diunggah oleh jamaah, status DP pending.
            // =========================================================================
            [
                'days_ago' => 12,
                'source' => 'online',
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
                'variant' => $getVar(3),
                'room_type' => 'triple',
                'pic_name' => 'Dewi Sartika',
                'pic_email' => 'dewi.sartika@dummy-jamaah.test',
                'pic_phone' => '6281211110004',
                'pic_gender' => 'perempuan',
                'pic_birth_place' => 'Bogor',
                'pic_birth_date' => '1993-07-19',
                'pic_address' => 'Jl. Pajajaran No. 23, Kota Bogor, Jawa Barat',
                'members' => [
                    [
                        'name' => 'Dewi Sartika',
                        'birth_place' => 'Bogor',
                        'birth_date' => '1993-07-19',
                        'gender' => 'perempuan',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3271011907930005',
                        'address' => 'Jl. Pajajaran No. 23, Kota Bogor, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3271010101010018',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(11),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                ],
            ],

            // =========================================================================
            // 5. TAHAP 4: Jamaah Resmi (Admin, 1 Pax)
            // Kasus: DP diverifikasi Admin, resmi menjadi Calon Jamaah PT Zein.
            // =========================================================================
            [
                'days_ago' => 18,
                'source' => 'admin',
                'status' => Registration::STATUS_JAMAAH,
                'variant' => $getVar(4),
                'room_type' => 'double',
                'pic_name' => 'Drs. H. Sukarno',
                'pic_email' => 'sukarno@dummy-jamaah.test',
                'pic_phone' => '6281211110005',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Yogyakarta',
                'pic_birth_date' => '1962-09-10',
                'pic_address' => 'Jl. Malioboro No. 45, Kota Yogyakarta, D.I. Yogyakarta',
                'members' => [
                    [
                        'name' => 'Drs. H. Sukarno',
                        'birth_place' => 'Yogyakarta',
                        'birth_date' => '1962-09-10',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3471011009620006',
                        'address' => 'Jl. Malioboro No. 45, Kota Yogyakarta, D.I. Yogyakarta',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3471010101010022',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B8234567',
                        'passport_file' => $files['passport'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(17),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                ],
            ],

            // =========================================================================
            // 6. TAHAP 5: Cicilan Pelunasan (Agen, Multi 3 Pax: Keluarga Ayah, Ibu, Anak)
            // Kasus: Ada payment ditolak dalam riwayat + cicilan berikutnya disetujui.
            // =========================================================================
            [
                'days_ago' => 22,
                'source' => 'agen',
                'status' => Registration::STATUS_CICILAN_PELUNASAN,
                'variant' => $getVar(5),
                'room_type' => 'triple',
                'pic_name' => 'Hendra Wijaya',
                'pic_email' => 'hendra.wijaya@dummy-jamaah.test',
                'pic_phone' => '6281211110006',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Medan',
                'pic_birth_date' => '1979-03-25',
                'pic_address' => 'Jl. Gatot Subroto No. 102, Medan, Sumatera Utara',
                'members' => [
                    [
                        'name' => 'Hendra Wijaya',
                        'birth_place' => 'Medan',
                        'birth_date' => '1979-03-25',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '1271012503790007',
                        'address' => 'Jl. Gatot Subroto No. 102, Medan, Sumatera Utara',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '1271010101010033',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(21),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Ratna Dewi',
                        'birth_place' => 'Medan',
                        'birth_date' => '1981-12-10',
                        'gender' => 'perempuan',
                        'marital_status' => 'menikah',
                        'relationship' => 'istri',
                        'has_ktp' => true,
                        'nik' => '1271011012810008',
                        'address' => 'Jl. Gatot Subroto No. 102, Medan, Sumatera Utara',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '1271010101010033',
                        'kk_file' => $files['kk'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(21),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Rizky Pratama Wijaya',
                        'birth_place' => 'Medan',
                        'birth_date' => '2005-06-18',
                        'gender' => 'laki-laki',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'anak',
                        'has_ktp' => true,
                        'nik' => '1271011806050009',
                        'address' => 'Jl. Gatot Subroto No. 102, Medan, Sumatera Utara',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '1271010101010033',
                        'kk_file' => $files['kk'],
                        'birth_certificate_file' => $files['birth_cert'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(21),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'AKTA_LAHIR', 'file_path' => $files['birth_cert'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DITOLAK,
                        'amount' => 15000000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 5,
                        'rejection_reason' => 'Bukti transfer terpotong dan nominal transfer Rp 15.000.000 tidak sesuai mutasi rekening perusahaan.',
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DISETUJUI,
                        'amount' => 20000000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 7,
                    ],
                ],
            ],

            // =========================================================================
            // 7. TAHAP 5: Cicilan Pelunasan (Online, 1 Pax)
            // Kasus: Cicilan 2 baru saja diunggah dan sedang menunggu verifikasi Admin.
            // =========================================================================
            [
                'days_ago' => 28,
                'source' => 'online',
                'status' => Registration::STATUS_CICILAN_PELUNASAN,
                'variant' => $getVar(6),
                'room_type' => 'quad',
                'pic_name' => 'Maya Anggraini',
                'pic_email' => 'maya.anggraini@dummy-jamaah.test',
                'pic_phone' => '6281211110007',
                'pic_gender' => 'perempuan',
                'pic_birth_place' => 'Malang',
                'pic_birth_date' => '1995-10-08',
                'pic_address' => 'Jl. Ijen No. 15, Malang, Jawa Timur',
                'members' => [
                    [
                        'name' => 'Maya Anggraini',
                        'birth_place' => 'Malang',
                        'birth_date' => '1995-10-08',
                        'gender' => 'perempuan',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3573010810950010',
                        'address' => 'Jl. Ijen No. 15, Malang, Jawa Timur',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3573010101010041',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(27),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
                        'amount' => 15000000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 27,
                    ],
                ],
            ],

            // =========================================================================
            // 8. TAHAP 6: Lunas (Online, Multi 4 Pax: Keluarga Besar)
            // Kasus: Pembayaran 100% Lunas, Dokumen Keberangkatan (Tahap 7) belum diunggah.
            // =========================================================================
            [
                'days_ago' => 35,
                'source' => 'online',
                'status' => Registration::STATUS_LUNAS,
                'variant' => $getVar(7),
                'room_type' => 'quad',
                'pic_name' => 'H. Arif Budiman',
                'pic_email' => 'arif.budiman@dummy-jamaah.test',
                'pic_phone' => '6281211110008',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Jakarta',
                'pic_birth_date' => '1974-05-15',
                'pic_address' => 'Jl. Tebet Barat Raya No. 40, Jakarta Selatan, DKI Jakarta',
                'members' => [
                    [
                        'name' => 'H. Arif Budiman',
                        'birth_place' => 'Jakarta',
                        'birth_date' => '1974-05-15',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3174011505740011',
                        'address' => 'Jl. Tebet Barat Raya No. 40, Jakarta Selatan, DKI Jakarta',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3174010101010055',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B9112233',
                        'passport_file' => $files['passport'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(34),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Hj. Nurul Hidayah',
                        'birth_place' => 'Jakarta',
                        'birth_date' => '1977-11-22',
                        'gender' => 'perempuan',
                        'marital_status' => 'menikah',
                        'relationship' => 'istri',
                        'has_ktp' => true,
                        'nik' => '3174012211770012',
                        'address' => 'Jl. Tebet Barat Raya No. 40, Jakarta Selatan, DKI Jakarta',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3174010101010055',
                        'kk_file' => $files['kk'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(34),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Muhammad Farhan Budiman',
                        'birth_place' => 'Jakarta',
                        'birth_date' => '2003-08-10',
                        'gender' => 'laki-laki',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'anak',
                        'has_ktp' => true,
                        'nik' => '3174011008030013',
                        'address' => 'Jl. Tebet Barat Raya No. 40, Jakarta Selatan, DKI Jakarta',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3174010101010055',
                        'kk_file' => $files['kk'],
                        'birth_certificate_file' => $files['birth_cert'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(34),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'AKTA_LAHIR', 'file_path' => $files['birth_cert'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Aisyah Azzahra Budiman',
                        'birth_place' => 'Jakarta',
                        'birth_date' => '2007-04-03',
                        'gender' => 'perempuan',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'anak',
                        'has_ktp' => true,
                        'nik' => '3174010304070014',
                        'address' => 'Jl. Tebet Barat Raya No. 40, Jakarta Selatan, DKI Jakarta',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3174010101010055',
                        'kk_file' => $files['kk'],
                        'birth_certificate_file' => $files['birth_cert'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(34),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'AKTA_LAHIR', 'file_path' => $files['birth_cert'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DISETUJUI,
                        'amount' => 95200000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 20,
                    ],
                ],
            ],

            // =========================================================================
            // 9. TAHAP 7: Menunggu Kelengkapan Keberangkatan (Admin, Multi 2 Pax: Suami-Istri)
            // Kasus: Lunas, Dokumen Keberangkatan sebagian pending & ditolak (Pas Foto latar biru).
            // =========================================================================
            [
                'days_ago' => 45,
                'source' => 'admin',
                'status' => Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                'variant' => $getVar(8),
                'room_type' => 'double',
                'pic_name' => 'H. Wahyu Hidayat',
                'pic_email' => 'wahyu.hidayat@dummy-jamaah.test',
                'pic_phone' => '6281211110009',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Solo',
                'pic_birth_date' => '1969-01-30',
                'pic_address' => 'Jl. Slamet Riyadi No. 70, Surakarta, Jawa Tengah',
                'members' => [
                    [
                        'name' => 'H. Wahyu Hidayat',
                        'birth_place' => 'Solo',
                        'birth_date' => '1969-01-30',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3372013001690015',
                        'address' => 'Jl. Slamet Riyadi No. 70, Surakarta, Jawa Tengah',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3372010101010066',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B6334455',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(44),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'menunggu_verifikasi'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Hj. Endang Sulastri',
                        'birth_place' => 'Solo',
                        'birth_date' => '1972-09-14',
                        'gender' => 'perempuan',
                        'marital_status' => 'menikah',
                        'relationship' => 'istri',
                        'has_ktp' => true,
                        'nik' => '3372011409720016',
                        'address' => 'Jl. Slamet Riyadi No. 70, Surakarta, Jawa Tengah',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3372010101010066',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B6334456',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(44),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'valid'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'ditolak', 'rejection_reason' => 'Background pas foto berwarna biru. Wajib berlatar belakang putih polos dengan fokus wajah 80% tanpa kacamata.'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DISETUJUI,
                        'amount' => 40600000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 15,
                    ],
                ],
            ],

            // =========================================================================
            // 10. TAHAP 8: Berangkat / Siap Berangkat (Agen, Multi 2 Pax: Suami-Istri)
            // Kasus: Lunas, seluruh dokumen awal & keberangkatan (Visa, Vaksin, Foto) VALID.
            // =========================================================================
            [
                'days_ago' => 60,
                'source' => 'agen',
                'status' => Registration::STATUS_BERANGKAT,
                'variant' => $getVar(0),
                'room_type' => 'double',
                'pic_name' => 'H. Faisal Tanjung',
                'pic_email' => 'faisal.tanjung@dummy-jamaah.test',
                'pic_phone' => '6281211110010',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Padang',
                'pic_birth_date' => '1978-04-18',
                'pic_address' => 'Jl. Khatib Sulaiman No. 89, Kota Padang, Sumatera Barat',
                'members' => [
                    [
                        'name' => 'H. Faisal Tanjung',
                        'birth_place' => 'Padang',
                        'birth_date' => '1978-04-18',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '1371011804780017',
                        'address' => 'Jl. Khatib Sulaiman No. 89, Kota Padang, Sumatera Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '1371010101010077',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B5443322',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(58),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'valid'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Hj. Halimah',
                        'birth_place' => 'Bukittinggi',
                        'birth_date' => '1980-10-12',
                        'gender' => 'perempuan',
                        'marital_status' => 'menikah',
                        'relationship' => 'istri',
                        'has_ktp' => true,
                        'nik' => '1371011210800018',
                        'address' => 'Jl. Khatib Sulaiman No. 89, Kota Padang, Sumatera Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '1371010101010077',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B5443323',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(58),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'valid'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DISETUJUI,
                        'amount' => 51800000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 20,
                    ],
                ],
            ],

            // =========================================================================
            // 11. TAHAP 9: Selesai (Online, Multi 3 Pax: Anak Mengajak Kedua Orang Tua)
            // Kasus: Ibadah telah selesai, arsip masa lalu (135 hari lalu).
            // =========================================================================
            [
                'days_ago' => 135,
                'source' => 'online',
                'status' => Registration::STATUS_SELESAI,
                'variant' => $getVar(1),
                'room_type' => 'triple',
                'pic_name' => 'Aditya Pratama',
                'pic_email' => 'aditya.pratama@dummy-jamaah.test',
                'pic_phone' => '6281211110011',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Cirebon',
                'pic_birth_date' => '1990-06-25',
                'pic_address' => 'Jl. Kartini No. 50, Kota Cirebon, Jawa Barat',
                'members' => [
                    [
                        'name' => 'Aditya Pratama',
                        'birth_place' => 'Cirebon',
                        'birth_date' => '1990-06-25',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3274012506900019',
                        'address' => 'Jl. Kartini No. 50, Kota Cirebon, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3274010101010088',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B4112233',
                        'passport_file' => $files['passport'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(133),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'valid'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'H. Mansyur',
                        'birth_place' => 'Cirebon',
                        'birth_date' => '1959-03-12',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'orang_tua',
                        'has_ktp' => true,
                        'nik' => '3274011203590020',
                        'address' => 'Jl. Kartini No. 50, Kota Cirebon, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3274010101010088',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B4112234',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(133),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'valid'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'valid'],
                        ],
                    ],
                    [
                        'name' => 'Hj. Aminah',
                        'birth_place' => 'Kuningan',
                        'birth_date' => '1963-07-28',
                        'gender' => 'perempuan',
                        'marital_status' => 'menikah',
                        'relationship' => 'orang_tua',
                        'has_ktp' => true,
                        'nik' => '3274012807630021',
                        'address' => 'Jl. Kartini No. 50, Kota Cirebon, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3274010101010088',
                        'kk_file' => $files['kk'],
                        'no_passport' => 'B4112235',
                        'passport_file' => $files['passport'],
                        'marriage_book_file' => $files['marriage_book'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(133),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                            ['code' => 'PASPOR', 'file_path' => $files['passport'], 'status' => 'valid'],
                            ['code' => 'BUKU_NIKAH', 'file_path' => $files['marriage_book'], 'status' => 'valid'],
                            ['code' => 'VISA', 'file_path' => $files['visa'], 'status' => 'valid'],
                            ['code' => 'VAKSIN_MENINGITIS', 'file_path' => $files['vaksin'], 'status' => 'valid'],
                            ['code' => 'PAS_FOTO', 'file_path' => $files['pas_foto'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DISETUJUI,
                        'amount' => 69300000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 25,
                    ],
                ],
            ],

            // =========================================================================
            // 12. EDGE CASE: Refund Pending (Online, 1 Pax, Status Jamaah)
            // Kasus: Jamaah mengajukan permohonan pembatalan karena tugas kedinasan mendadak.
            // =========================================================================
            [
                'days_ago' => 15,
                'source' => 'online',
                'status' => Registration::STATUS_JAMAAH,
                'cancellation_status' => RegistrationCancellation::STATUS_PENDING,
                'variant' => $getVar(2),
                'room_type' => 'quad',
                'pic_name' => 'Hendro Subroto',
                'pic_email' => 'hendro.subroto@dummy-jamaah.test',
                'pic_phone' => '6281211110012',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Semarang',
                'pic_birth_date' => '1986-09-04',
                'pic_address' => 'Jl. Pahlawan No. 12, Semarang, Jawa Tengah',
                'members' => [
                    [
                        'name' => 'Hendro Subroto',
                        'birth_place' => 'Semarang',
                        'birth_date' => '1986-09-04',
                        'gender' => 'laki-laki',
                        'marital_status' => 'belum_menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3374010409860022',
                        'address' => 'Jl. Pahlawan No. 12, Semarang, Jawa Tengah',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3374010101010099',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(14),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                ],
                'cancellation' => [
                    'status' => RegistrationCancellation::STATUS_PENDING,
                    'reason' => 'Mendapatkan tugas penempatan dinas luar negeri selama 6 bulan dari kementerian/perusahaan yang tidak dapat ditunda.',
                    'category' => 'Setelah Menjadi Pendaftar / > 25 Hari (2%)',
                    'fee_percentage' => 2,
                    'requested_day_offset' => 10,
                ],
            ],

            // =========================================================================
            // 13. EDGE CASE: Refund Disetujui (Admin, 1 Pax, Status Dibatalkan)
            // Kasus: Pembatalan disetujui Admin, status dibatalkan, kuota dibebaskan.
            // =========================================================================
            [
                'days_ago' => 50,
                'source' => 'admin',
                'status' => Registration::STATUS_DIBATALKAN,
                'cancellation_status' => RegistrationCancellation::STATUS_APPROVED,
                'variant' => $getVar(3),
                'room_type' => 'quad',
                'pic_name' => 'Ibu Suryani Ningsih',
                'pic_email' => 'suryani.ningsih@dummy-jamaah.test',
                'pic_phone' => '6281211110013',
                'pic_gender' => 'perempuan',
                'pic_birth_place' => 'Solo',
                'pic_birth_date' => '1966-12-17',
                'pic_address' => 'Jl. Veteran No. 34, Surakarta, Jawa Tengah',
                'members' => [
                    [
                        'name' => 'Ibu Suryani Ningsih',
                        'birth_place' => 'Solo',
                        'birth_date' => '1966-12-17',
                        'gender' => 'perempuan',
                        'marital_status' => 'cerai_mati',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3372011712660023',
                        'address' => 'Jl. Veteran No. 34, Surakarta, Jawa Tengah',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3372010101010111',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(48),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                ],
                'cancellation' => [
                    'status' => RegistrationCancellation::STATUS_APPROVED,
                    'reason' => 'Kondisi kesehatan mendadak memerlukan tindakan operasi sendi lutut dan masa pemulihan medis selama 3 bulan.',
                    'category' => 'Setelah Menjadi Pendaftar / > 25 Hari (2%)',
                    'fee_percentage' => 2,
                    'requested_day_offset' => 25,
                ],
            ],

            // =========================================================================
            // 14. EDGE CASE: Refund Ditolak (Agen, 1 Pax, Status Tetap Cicilan Pelunasan)
            // Kasus: Permohonan pembatalan ditolak karena tiket pesawat non-refundable telah issued.
            // =========================================================================
            [
                'days_ago' => 25,
                'source' => 'agen',
                'status' => Registration::STATUS_CICILAN_PELUNASAN,
                'cancellation_status' => RegistrationCancellation::STATUS_REJECTED,
                'variant' => $getVar(4),
                'room_type' => 'quad',
                'pic_name' => 'Raden Gunawan',
                'pic_email' => 'raden.gunawan@dummy-jamaah.test',
                'pic_phone' => '6281211110014',
                'pic_gender' => 'laki-laki',
                'pic_birth_place' => 'Bandung',
                'pic_birth_date' => '1983-05-20',
                'pic_address' => 'Jl. Dago No. 120, Kota Bandung, Jawa Barat',
                'members' => [
                    [
                        'name' => 'Raden Gunawan',
                        'birth_place' => 'Bandung',
                        'birth_date' => '1983-05-20',
                        'gender' => 'laki-laki',
                        'marital_status' => 'menikah',
                        'relationship' => 'diri_sendiri',
                        'has_ktp' => true,
                        'nik' => '3273012005830024',
                        'address' => 'Jl. Dago No. 120, Kota Bandung, Jawa Barat',
                        'ktp_file' => $files['ktp'],
                        'no_kk' => '3273010101010222',
                        'kk_file' => $files['kk'],
                        'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'verified_at' => Carbon::now()->subDays(24),
                        'verified_by' => 1,
                        'uploaded_docs' => [
                            ['code' => 'KTP', 'file_path' => $files['ktp'], 'status' => 'valid'],
                            ['code' => 'KK', 'file_path' => $files['kk'], 'status' => 'valid'],
                        ],
                    ],
                ],
                'payments' => [
                    [
                        'type' => Payment::TYPE_DP,
                        'status' => Payment::STATUS_DISETUJUI,
                        'proof_file' => $files['payment'],
                        'day_offset' => 1,
                    ],
                    [
                        'type' => Payment::TYPE_PELUNASAN,
                        'status' => Payment::STATUS_DISETUJUI,
                        'amount' => 10000000,
                        'proof_file' => $files['payment'],
                        'day_offset' => 10,
                    ],
                ],
                'cancellation' => [
                    'status' => RegistrationCancellation::STATUS_REJECTED,
                    'reason' => 'Mengajukan pembatalan karena jadwal cuti kerja berbenturan dengan agenda internal kantor.',
                    'rejection_reason' => 'Tiket penerbangan grup dan akomodasi hotel Makkah-Madinah telah diterbitkan oleh maskapai (non-refundable). Jamaah diarahkan untuk opsi reschedule ke jadwal keberangkatan berikutnya.',
                    'category' => 'Setelah Menjadi Pendaftar / > 25 Hari (2%)',
                    'fee_percentage' => 2,
                    'requested_day_offset' => 12,
                ],
            ],
        ];
    }
}
