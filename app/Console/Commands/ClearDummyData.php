<?php

namespace App\Console\Commands;

use App\Services\DummyDataCleaner;
use Illuminate\Console\Command;

class ClearDummyData extends Command
{
    protected $signature = 'dummy:clear';

    protected $description = 'Hapus HANYA data dummy (email @dummy.test, agen DUM*, paket [DUMMY]) beserta relasinya.';

    public function handle(DummyDataCleaner $cleaner): int
    {
        if (app()->environment('production')) {
            $this->error('❌ dummy:clear DILARANG dijalankan di environment production.');
            return self::FAILURE;
        }

        if (!app()->environment(['local', 'testing'])) {
            $this->error('❌ dummy:clear hanya boleh dijalankan pada environment local/testing.');
            return self::FAILURE;
        }

        $this->info('🧹 Menghapus data dummy...');
        $stats = $cleaner->purge();

        $this->table(
            ['Jenis Data', 'Jumlah Dihapus'],
            [
                ['Pendaftaran', $stats['registrations']],
                ['Anggota Jamaah', $stats['members']],
                ['Akun Dummy', $stats['users']],
                ['Paket [DUMMY]', $stats['packages']],
            ]
        );

        $this->info('✅ Selesai. Data asli dan tabel agent_commissions tidak disentuh.');

        return self::SUCCESS;
    }
}
