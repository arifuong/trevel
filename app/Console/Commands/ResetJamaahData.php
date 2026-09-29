<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Services\ImageUploadService;
use Database\Seeders\AdminSeeder;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;

class ResetJamaahData extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'system:reset-jamaah-data
                            {--dry-run : Menjalankan simulasi ringkasan data yang akan dihapus tanpa menghapus data nyata}
                            {--force : Lewati konfirmasi interaktif (hanya untuk testing di environment local/testing)}
                            {--clean-audit-logs : Ikut menghapus audit log terkait jamaah/agen (default: dipertahankan untuk jejak forensik)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Bersihkan seluruh data transaksional jamaah, pendaftaran, dokumen, pembayaran, dan akun non-admin (kecuali Admin/Super Admin) tanpa menyentuh data master.';

    /**
     * Frasa konfirmasi eksplisit untuk mencegah eksekusi tidak sengaja.
     */
    public const CONFIRMATION_PHRASE = 'HAPUS SEMUA DATA JAMAAH';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        // ═══════════════════════════════════════════════════════════════
        // 1. PENGAMAN LINGKUNGAN (ENVIRONMENT SAFETY GUARD)
        // ═══════════════════════════════════════════════════════════════
        $env = app()->environment();
        if ($this->laravel->environment('production') || config('app.env') === 'production' || !$this->laravel->environment(['local', 'development', 'testing'])) {
            $this->newLine();
            $this->error('╔════════════════════════════════════════════════════════════════════════════════╗');
            $this->error('║                          PENGAMAN KEAMANAN AKTIF                               ║');
            $this->error('╠════════════════════════════════════════════════════════════════════════════════╣');
            $this->error("║ Command ini DITOLAK karena sistem berjalan di environment: [{$env}]" . str_repeat(' ', max(0, 20 - strlen($env))) . '║');
            $this->error('║ Operasi reset data jamaah HANYA diizinkan pada: local, development, testing.   ║');
            $this->error('╚════════════════════════════════════════════════════════════════════════════════╝');
            $this->newLine();

            return self::FAILURE;
        }

        $isDryRun = (bool) $this->option('dry-run');
        $cleanAuditLogs = (bool) $this->option('clean-audit-logs');
        $isForce = (bool) $this->option('force');

        $this->displayBanner($isDryRun);

        // ═══════════════════════════════════════════════════════════════
        // 2. AUDIT DATA MASTER & AKUN ADMIN (DILINDUNGI & DIPERTAHANKAN)
        // ═══════════════════════════════════════════════════════════════
        $adminUsers = DB::table('users')
            ->whereIn('role', ['super_admin', 'admin'])
            ->get(['id', 'name', 'email', 'role']);

        $masterStats = $this->getMasterDataStats();
        $this->displayMasterDataSummary($masterStats, $adminUsers);

        // ═══════════════════════════════════════════════════════════════
        // 3. AUDIT DATA TRANSAKSIONAL YANG AKAN DIHAPUS
        // ═══════════════════════════════════════════════════════════════
        $targetUsers = DB::table('users')
            ->whereNotIn('role', ['super_admin', 'admin'])
            ->get(['id', 'name', 'email', 'role', 'avatar', 'created_at']);

        $targetUserIds = $targetUsers->pluck('id')->all();
        $targetUserEmails = $targetUsers->pluck('email')->all();

        // Kumpulkan file fisik berkas yang akan dihapus dari storage
        $physicalFiles = $this->collectPhysicalFilesToDelete($targetUsers);

        // Kumpulkan hitungan baris per tabel
        $tableSummary = $this->collectTableCounts($targetUserIds, $targetUserEmails, $cleanAuditLogs);

        $this->displayDeletionSummary($tableSummary, $targetUsers, count($physicalFiles), $cleanAuditLogs);

        // ═══════════════════════════════════════════════════════════════
        // 4. PENANGANAN MODE --dry-run
        // ═══════════════════════════════════════════════════════════════
        if ($isDryRun) {
            $this->newLine();
            $this->info('┌────────────────────────────────────────────────────────────────────────┐');
            $this->info('│  [DRY-RUN BERHASIL] SIMULASI SELESAI                                  │');
            $this->info('│  Tidak ada data database atau file storage yang dihapus.              │');
            $this->info('│  Untuk mengeksekusi penghapusan nyata, jalankan tanpa opsi --dry-run:  │');
            $this->info('│    php artisan system:reset-jamaah-data                                │');
            $this->info('└────────────────────────────────────────────────────────────────────────┘');
            $this->newLine();

            return self::SUCCESS;
        }

        // ═══════════════════════════════════════════════════════════════
        // 5. KONFIRMASI EKSPLISIT DENGAN FRASA KETIK
        // ═══════════════════════════════════════════════════════════════
        if (!$isForce) {
            $this->newLine();
            $this->warn('╔════════════════════════════════════════════════════════════════════════════════╗');
            $this->warn('║                          KONFIRMASI EKSEKUSI NYATA                             ║');
            $this->warn('╠════════════════════════════════════════════════════════════════════════════════╣');
            $this->warn('║ PERINGATAN: Ini adalah operasi DESTRUKTIF & PERMANEN.                          ║');
            $this->warn('║ Seluruh data pendaftaran jamaah, berkas dokumen, bukti pembayaran,             ║');
            $this->warn('║ dan akun jamaah/agen akan DIHAPUS TOTAL dan TIDAK DAPAT DIKEMBALIKAN.          ║');
            $this->warn('╚════════════════════════════════════════════════════════════════════════════════╝');
            $this->newLine();

            $input = $this->ask('Ketik frasa "' . self::CONFIRMATION_PHRASE . '" (persis) untuk melanjutkan');

            if ($input !== self::CONFIRMATION_PHRASE) {
                $this->newLine();
                $this->warn('Konfirmasi dibatalkan atau frasa tidak sesuai. Operasi reset jamaah dihentikan dengan aman.');
                $this->newLine();

                return self::SUCCESS;
            }
        }

        // ═══════════════════════════════════════════════════════════════
        // 6. EKSEKUSI DATABASE TRANSACTION (CHILD DULU LALU PARENT)
        // ═══════════════════════════════════════════════════════════════
        $startTime = microtime(true);
        $deletedCounts = [];

        $this->info('Memulai transaksi database pembersihan data jamaah...');

        DB::beginTransaction();

        try {
            // Step 1: Riwayat verifikasi berkas dokumen
            if (Schema::hasTable('document_verification_histories')) {
                $deletedCounts['document_verification_histories'] = DB::table('document_verification_histories')->delete();
            }

            // Step 2: Berkas dokumen jamaah
            if (Schema::hasTable('jamaah_documents')) {
                $deletedCounts['jamaah_documents'] = DB::table('jamaah_documents')->delete();
            }

            // Step 3: Pembayaran & bukti bayar
            if (Schema::hasTable('payments')) {
                $deletedCounts['payments'] = DB::table('payments')->delete();
            }

            // Step 4: Tagihan / Invoices
            if (Schema::hasTable('invoices')) {
                $deletedCounts['invoices'] = DB::table('invoices')->delete();
            }

            // Step 5: Permohonan pembatalan & pengembalian dana
            if (Schema::hasTable('registration_cancellations')) {
                $deletedCounts['registration_cancellations'] = DB::table('registration_cancellations')->delete();
            }

            // Step 6: Anggota keluarga / rombongan pendaftaran
            if (Schema::hasTable('registration_members')) {
                $deletedCounts['registration_members'] = DB::table('registration_members')->delete();
            }

            // Step 7: Data registrasi / booking induk
            if (Schema::hasTable('registrations')) {
                $deletedCounts['registrations'] = DB::table('registrations')->delete();
            }

            // Step 8: Notifikasi terkait akun jamaah / agen (jika tabel ada)
            if (Schema::hasTable('notifications')) {
                $deletedCounts['notifications'] = DB::table('notifications')
                    ->where('notifiable_type', User::class)
                    ->whereIn('notifiable_id', $targetUserIds)
                    ->delete();
            }

            // Step 9: OTP Verifications lama (jika tabel ada)
            if (Schema::hasTable('otp_verifications')) {
                $deletedCounts['otp_verifications'] = DB::table('otp_verifications')->delete();
            }

            // Step 10: Session login & token reset password milik akun yang dihapus
            if (Schema::hasTable('sessions') && !empty($targetUserIds)) {
                $deletedCounts['sessions'] = DB::table('sessions')
                    ->whereIn('user_id', $targetUserIds)
                    ->delete();
            }
            if (Schema::hasTable('password_reset_tokens') && !empty($targetUserEmails)) {
                $deletedCounts['password_reset_tokens'] = DB::table('password_reset_tokens')
                    ->whereIn('email', $targetUserEmails)
                    ->delete();
            }

            // Step 11: Audit logs (hanya jika opsi --clean-audit-logs aktif)
            if ($cleanAuditLogs && Schema::hasTable('audit_logs') && !empty($targetUserIds)) {
                $deletedCounts['audit_logs'] = DB::table('audit_logs')
                    ->where(function ($q) use ($targetUserIds) {
                        $q->whereIn('user_id', $targetUserIds)
                          ->orWhere('auditable_type', 'App\\Models\\Registration');
                    })
                    ->delete();
            }

            // Step 12: Akun pengguna selain admin/super_admin (jamaah & agen)
            $deletedCounts['users'] = DB::table('users')
                ->whereNotIn('role', ['super_admin', 'admin'])
                ->delete();

            // Step 13: Reset kolom counter denormalized kuota terpakai (jika ada)
            $this->resetQuotaCounters();

            // Commit transaksi
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            Log::error('[ResetJamaahData] Transaksi gagal di-rollback: ' . $e->getMessage(), [
                'exception' => $e,
            ]);

            $this->newLine();
            $this->error('TERJADI KESALAHAN! Transaksi database telah di-ROLLBACK sepenuhnya.');
            $this->error('Pesan Error: ' . $e->getMessage());
            $this->newLine();

            return self::FAILURE;
        }

        // ═══════════════════════════════════════════════════════════════
        // 7. PENGHAPUSAN FILE FISIK DARI STORAGE (SETELAH COMMIT SUKSES)
        // ═══════════════════════════════════════════════════════════════
        $deletedFileCount = 0;
        $imageService = app(ImageUploadService::class);
        foreach ($physicalFiles as $file) {
            if (!empty($file) && $imageService->deleteFile($file)) {
                $deletedFileCount++;
            }
        }

        $durationMs = round((microtime(true) - $startTime) * 1000, 2);

        // ═══════════════════════════════════════════════════════════════
        // 8. VERIFIKASI AKHIR AKUN ADMIN
        // ═══════════════════════════════════════════════════════════════
        $adminCountAfter = DB::table('users')
            ->whereIn('role', ['super_admin', 'admin'])
            ->count();

        $adminSafe = $adminCountAfter >= $adminUsers->count();
        if (!$adminSafe) {
            $this->warn('Peringatan: Jumlah akun admin berkurang! Menjalankan AdminSeeder otomatis...');
            Artisan::call('db:seed', ['--class' => AdminSeeder::class, '--force' => true]);
        }

        // ═══════════════════════════════════════════════════════════════
        // 9. LAPORAN AKHIR EKSEKUSI
        // ═══════════════════════════════════════════════════════════════
        $this->displayExecutionReport($deletedCounts, $deletedFileCount, $durationMs, $adminCountAfter);

        return self::SUCCESS;
    }

    /**
     * Tampilkan banner header command.
     */
    protected function displayBanner(bool $isDryRun): void
    {
        $mode = $isDryRun ? 'SIMULASI (DRY-RUN)' : 'EKSEKUSI PEMBERSIHAN';
        $color = $isDryRun ? 'cyan' : 'yellow';

        $this->newLine();
        $this->line("<fg={$color};options=bold>========================================================================</>");
        $this->line("<fg={$color};options=bold>  SISTEM INFORMASI MANAJEMEN TRAVEL UMRAH & HAJI PT ZEIN INTERNATIONAL  </>");
        $this->line("<fg={$color};options=bold>  RESET & PEMBERSIHAN SELURUH DATA JAMAAH & AKUN NON-ADMIN [{$mode}]  </>");
        $this->line("<fg={$color};options=bold>========================================================================</>");
        $this->line(" Lingkungan Sistem: <fg=green;options=bold>" . strtoupper(app()->environment()) . "</> (Aman untuk operasional)");
        $this->newLine();
    }

    /**
     * Kumpulkan statistik data master yang dilindungi.
     */
    protected function getMasterDataStats(): array
    {
        return [
            'Paket Perjalanan (packages)' => Schema::hasTable('packages') ? DB::table('packages')->count() : 0,
            'Varian / Tier Paket (package_variants)' => Schema::hasTable('package_variants') ? DB::table('package_variants')->count() : 0,
            'Harga Varian Kamar (package_variant_prices)' => Schema::hasTable('package_variant_prices') ? DB::table('package_variant_prices')->count() : 0,
            'Data Hotel Makkah/Madinah (hotels)' => Schema::hasTable('hotels') ? DB::table('hotels')->count() : 0,
            'Data Maskapai Penerbangan (airlines)' => Schema::hasTable('airlines') ? DB::table('airlines')->count() : 0,
            'Master Jenis Dokumen (document_types)' => Schema::hasTable('document_types') ? DB::table('document_types')->count() : 0,
            'Galeri Foto Publik (galleries)' => Schema::hasTable('galleries') ? DB::table('galleries')->count() : 0,
            'Pengaturan Sistem & DP (system_settings)' => Schema::hasTable('system_settings') ? DB::table('system_settings')->count() : 0,
        ];
    }

    /**
     * Tampilkan ringkasan data master & akun admin yang terlindungi.
     */
    protected function displayMasterDataSummary(array $stats, $adminUsers): void
    {
        $this->info('1. DATA MASTER & AKUN MANAJEMEN YANG DILINDUNGI (100% AMAN / TIDAK DISENTUH):');
        
        $masterRows = [];
        foreach ($stats as $entity => $count) {
            $masterRows[] = [$entity, $count, 'DIPERTAHANKAN (Master Data)'];
        }
        $this->table(['Entitas Data Master', 'Jumlah Baris', 'Status'], $masterRows);

        $this->newLine();
        $this->info('2. AKUN ADMINISTRATOR / SUPER ADMIN YANG DIPERTAHANKAN:');
        $adminRows = $adminUsers->map(fn ($u) => [
            $u->id,
            $u->name,
            $u->email,
            strtoupper($u->role),
            'DIPERTAHANKAN',
        ])->toArray();

        $this->table(['ID', 'Nama', 'Email', 'Role', 'Status'], $adminRows);
    }

    /**
     * Kumpulkan hitungan baris per tabel transaksi yang akan dibersihkan.
     */
    protected function collectTableCounts(array $targetUserIds, array $targetUserEmails, bool $cleanAuditLogs): array
    {
        return [
            [
                'table' => 'document_verification_histories',
                'description' => 'Riwayat audit verifikasi dokumen jamaah',
                'count' => Schema::hasTable('document_verification_histories') ? DB::table('document_verification_histories')->count() : 0,
            ],
            [
                'table' => 'jamaah_documents',
                'description' => 'Catatan berkas dokumen jamaah (KTP, KK, Paspor, dll)',
                'count' => Schema::hasTable('jamaah_documents') ? DB::table('jamaah_documents')->count() : 0,
            ],
            [
                'table' => 'payments',
                'description' => 'Transaksi setoran DP & cicilan pelunasan',
                'count' => Schema::hasTable('payments') ? DB::table('payments')->count() : 0,
            ],
            [
                'table' => 'invoices',
                'description' => 'Tagihan invoice pendaftaran jamaah',
                'count' => Schema::hasTable('invoices') ? DB::table('invoices')->count() : 0,
            ],
            [
                'table' => 'registration_cancellations',
                'description' => 'Pengajuan pembatalan & refund pendaftaran',
                'count' => Schema::hasTable('registration_cancellations') ? DB::table('registration_cancellations')->count() : 0,
            ],
            [
                'table' => 'registration_members',
                'description' => 'Data anggota jamaah (anak, pasangan, keluarga)',
                'count' => Schema::hasTable('registration_members') ? DB::table('registration_members')->count() : 0,
            ],
            [
                'table' => 'registrations',
                'description' => 'Induk booking & pendaftaran paket',
                'count' => Schema::hasTable('registrations') ? DB::table('registrations')->count() : 0,
            ],
            [
                'table' => 'sessions',
                'description' => 'Sesi login aktif jamaah & agen',
                'count' => Schema::hasTable('sessions') && !empty($targetUserIds) ? DB::table('sessions')->whereIn('user_id', $targetUserIds)->count() : 0,
            ],
            [
                'table' => 'password_reset_tokens',
                'description' => 'Token reset kata sandi akun jamaah & agen',
                'count' => Schema::hasTable('password_reset_tokens') && !empty($targetUserEmails) ? DB::table('password_reset_tokens')->whereIn('email', $targetUserEmails)->count() : 0,
            ],
            [
                'table' => 'notifications',
                'description' => 'Notifikasi sistem milik akun jamaah & agen',
                'count' => Schema::hasTable('notifications') && !empty($targetUserIds) ? DB::table('notifications')->where('notifiable_type', User::class)->whereIn('notifiable_id', $targetUserIds)->count() : 0,
            ],
            [
                'table' => 'otp_verifications',
                'description' => 'Sisa riwayat kode OTP pendaftaran lama',
                'count' => Schema::hasTable('otp_verifications') ? DB::table('otp_verifications')->count() : 0,
            ],
            [
                'table' => 'audit_logs',
                'description' => $cleanAuditLogs ? 'Log audit terkait jamaah/agen (opsi aktif)' : 'Log audit sistem (REKOMENDASI: DIPERTAHANKAN)',
                'count' => $cleanAuditLogs ? (Schema::hasTable('audit_logs') && !empty($targetUserIds) ? DB::table('audit_logs')->whereIn('user_id', $targetUserIds)->orWhere('auditable_type', 'App\\Models\\Registration')->count() : 0) : 0,
            ],
            [
                'table' => 'users (jamaah & agen)',
                'description' => 'Akun pengguna role jamaah & agen',
                'count' => count($targetUserIds),
            ],
        ];
    }

    /**
     * Kumpulkan seluruh path file fisik yang perlu dibersihkan dari Storage.
     */
    protected function collectPhysicalFilesToDelete($targetUsers): array
    {
        $files = [];

        // 1. Dokumen dari tabel jamaah_documents
        if (Schema::hasTable('jamaah_documents')) {
            $docFiles = DB::table('jamaah_documents')
                ->whereNotNull('file_path')
                ->pluck('file_path')
                ->all();
            $files = array_merge($files, $docFiles);
        }

        // 2. Berkas dari tabel registration_members (ktp, kk, passport, buku nikah, akta)
        if (Schema::hasTable('registration_members')) {
            $members = DB::table('registration_members')->get([
                'ktp_file',
                'kk_file',
                'passport_file',
                'marriage_book_file',
                'birth_certificate_file',
            ]);

            foreach ($members as $m) {
                if ($m->ktp_file) $files[] = $m->ktp_file;
                if ($m->kk_file) $files[] = $m->kk_file;
                if ($m->passport_file) $files[] = $m->passport_file;
                if ($m->marriage_book_file) $files[] = $m->marriage_book_file;
                if ($m->birth_certificate_file) $files[] = $m->birth_certificate_file;
            }
        }

        // 3. Bukti transfer pembayaran dari tabel payments
        if (Schema::hasTable('payments')) {
            $paymentProofs = DB::table('payments')
                ->whereNotNull('proof_file')
                ->pluck('proof_file')
                ->all();
            $files = array_merge($files, $paymentProofs);
        }

        // 4. Avatar profil milik jamaah/agen (jangan sentuh avatar admin)
        foreach ($targetUsers as $user) {
            if (!empty($user->avatar)) {
                $files[] = $user->avatar;
            }
        }

        return array_values(array_unique(array_filter($files)));
    }

    /**
     * Tampilkan tabel ringkasan data yang akan dihapus.
     */
    protected function displayDeletionSummary(array $tableSummary, $targetUsers, int $physicalFilesCount, bool $cleanAuditLogs): void
    {
        $this->newLine();
        $this->info('3. RINGKASAN DATA TRANSAKSI & AKUN YANG AKAN DIHAPUS:');

        $rows = [];
        $totalRows = 0;
        foreach ($tableSummary as $item) {
            $totalRows += $item['count'];
            $status = $item['count'] > 0 ? '<fg=red;options=bold>AKAN DIHAPUS</>' : '<fg=gray>KOSONG (0)</>';
            $rows[] = [
                $item['table'],
                $item['description'],
                $item['count'],
                $status,
            ];
        }

        if (!$cleanAuditLogs) {
            $totalAudit = Schema::hasTable('audit_logs') ? DB::table('audit_logs')->count() : 0;
            $rows[] = [
                'audit_logs',
                'Log audit aktivitas sistem (' . $totalAudit . ' entri)',
                $totalAudit,
                '<fg=green;options=bold>DIPERTAHANKAN (Jejak Forensik)</>',
            ];
        }

        $this->table(['Nama Tabel / Entitas', 'Keterangan', 'Jumlah Baris', 'Tindakan'], $rows);

        $this->newLine();
        $this->line(" Total Estimasi Baris Data yang Akan Dihapus: <fg=yellow;options=bold>{$totalRows} baris</>");
        $this->line(" Total File Fisik Dokumen/Bukti Bayar di Storage: <fg=yellow;options=bold>{$physicalFilesCount} file</>");

        // Tampilkan daftar akun pengguna yang menjadi target
        $this->newLine();
        $this->info('4. DAFTAR AKUN PENGGUNA YANG AKAN DIHAPUS (' . $targetUsers->count() . ' Akun):');
        if ($targetUsers->isEmpty()) {
            $this->line('   <fg=gray>(Tidak ada akun jamaah/agen yang terdaftar)</>');
        } else {
            $userRows = $targetUsers->map(fn ($u) => [
                $u->id,
                $u->name,
                $u->email,
                strtoupper($u->role),
                $u->created_at ?? '-',
            ])->toArray();

            $this->table(['ID', 'Nama', 'Email', 'Role', 'Tanggal Daftar'], $userRows);
        }
    }

    /**
     * Reset seluruh counter denormalized kuota (jika kolom counter ada).
     */
    protected function resetQuotaCounters(): void
    {
        if (Schema::hasTable('departures') && Schema::hasColumn('departures', 'booked_count')) {
            DB::table('departures')->update(['booked_count' => 0]);
        }
        if (Schema::hasTable('packages') && Schema::hasColumn('packages', 'booked_count')) {
            DB::table('packages')->update(['booked_count' => 0]);
        }
        if (Schema::hasTable('package_variants') && Schema::hasColumn('package_variants', 'booked_count')) {
            DB::table('package_variants')->update(['booked_count' => 0]);
        }
    }

    /**
     * Tampilkan laporan akhir setelah eksekusi pembersihan selesai.
     */
    protected function displayExecutionReport(array $deletedCounts, int $deletedFiles, float $durationMs, int $adminCount): void
    {
        $this->newLine();
        $this->info('╔════════════════════════════════════════════════════════════════════════════════╗');
        $this->info('║                  LAPORAN AKHIR PEMBERSIHAN DATA SELESAI                        ║');
        $this->info('╚════════════════════════════════════════════════════════════════════════════════╝');
        $this->newLine();

        $rows = [];
        $totalDeleted = 0;
        foreach ($deletedCounts as $table => $count) {
            $totalDeleted += $count;
            $rows[] = [$table, $count, '<fg=green>BERHASIL DIHAPUS</>'];
        }
        $rows[] = ['File Fisik (Storage)', $deletedFiles, '<fg=green>BERHASIL DIBERSIHKAN</>'];

        $this->table(['Tabel / Sumber Daya', 'Jumlah Baris/File', 'Status'], $rows);

        $this->newLine();
        $this->line(" Total Baris Data Dihapus : <fg=green;options=bold>{$totalDeleted} baris</>");
        $this->line(" Total File Fisik Dihapus : <fg=green;options=bold>{$deletedFiles} file</>");
        $this->line(" Waktu Eksekusi           : <fg=green;options=bold>{$durationMs} ms</>");
        $this->line(" Status Akun Administrator: <fg=green;options=bold>{$adminCount} akun tetap utuh</>");
        $this->line(" Status Kuota Keberangkatan: <fg=green;options=bold>Semua paket & varian kembali ke kuota penuh</>");
        $this->newLine();
    }
}
