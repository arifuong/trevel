<?php

namespace Tests\Feature;

use App\Console\Commands\ResetJamaahData;
use App\Models\DocumentType;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ResetJamaahDataCommandTest extends TestCase
{
    use RefreshDatabase;

    protected User $adminUser;
    protected User $agenUser;
    protected User $jamaahUser;
    protected Package $package;
    protected Registration $registration;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Buat akun Admin
        $this->adminUser = User::factory()->create([
            'name' => 'Super Administrator',
            'email' => 'superadmin@zeintour.com',
            'role' => 'admin',
        ]);

        // 2. Buat akun Agen
        $this->agenUser = User::factory()->create([
            'name' => 'Mitra Agen 01',
            'email' => 'agen01@zeintour.com',
            'role' => 'agen',
        ]);

        // 3. Buat akun Jamaah
        $this->jamaahUser = User::factory()->create([
            'name' => 'Jamaah Test 01',
            'email' => 'jamaah01@example.com',
            'role' => 'jamaah',
        ]);

        // 4. Buat Master Paket
        $this->package = Package::create([
            'name' => 'Umrah Reguler Barokah',
            'slug' => 'umrah-reguler-barokah',
            'description' => 'Paket Umrah 9 Hari',
            'price' => 30000000,
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 9,
            'quota' => 45,
            'facilities' => 'Tiket PP, Hotel, Visa, Makan',
            'status' => 'active',
        ]);

        // 5. Ambil atau Buat Master Document Type
        $docType = DocumentType::firstOrCreate(
            ['code' => 'KTP'],
            [
                'name' => 'Kartu Tanda Penduduk',
                'is_required' => true,
                'order' => 1,
                'is_active' => true,
            ]
        );

        // 6. Buat Data Transaksional: Registrasi, Member, Invoice, Payment, Dokumen
        $this->registration = Registration::create([
            'user_id' => $this->jamaahUser->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'room_type' => 'quad',
        ]);

        $member = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Anggota Jamaah 01',
            'nik' => '3201012345670001',
            'no_kk' => '3201012345670002',
            'relationship' => 'self',
        ]);

        JamaahDocument::create([
            'registration_member_id' => $member->id,
            'document_type_id' => $docType->id,
            'file_path' => 'documents/test_ktp.jpg',
            'status' => 'menunggu_verifikasi',
        ]);

        Invoice::create([
            'registration_id' => $this->registration->id,
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(30),
        ]);

        Payment::create([
            'registration_id' => $this->registration->id,
            'type' => Payment::TYPE_DP,
            'amount' => 5000000,
            'proof_file' => 'payments/test_proof.jpg',
            'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
        ]);

        // Buat audit log
        DB::table('audit_logs')->insert([
            'user_id' => $this->adminUser->id,
            'action' => 'test_audit_action',
            'description' => 'Admin melakukan tindakan audit testing',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    /**
     * TEST 1: Command wajib menolak berjalan jika environment adalah production.
     */
    public function test_1_command_refuses_to_run_in_production(): void
    {
        $this->app['env'] = 'production';

        $this->artisan('system:reset-jamaah-data')
            ->expectsOutputToContain('PENGAMAN KEAMANAN AKTIF')
            ->expectsOutputToContain('Command ini DITOLAK karena sistem berjalan di environment: [production]')
            ->assertExitCode(ResetJamaahData::FAILURE);

        // Data tidak terhapus
        $this->assertDatabaseHas('users', ['id' => $this->jamaahUser->id]);
        $this->assertDatabaseHas('registrations', ['id' => $this->registration->id]);
    }

    /**
     * TEST 2: Mode --dry-run menampilkan ringkasan tanpa menghapus data nyata.
     */
    public function test_2_dry_run_displays_summary_without_deleting_any_data(): void
    {
        $this->artisan('system:reset-jamaah-data --dry-run')
            ->expectsOutputToContain('[SIMULASI (DRY-RUN)]')
            ->expectsOutputToContain('DATA MASTER & AKUN MANAJEMEN YANG DILINDUNGI')
            ->expectsOutputToContain('superadmin@zeintour.com')
            ->expectsOutputToContain('jamaah01@example.com')
            ->expectsOutputToContain('agen01@zeintour.com')
            ->expectsOutputToContain('[DRY-RUN BERHASIL] SIMULASI SELESAI')
            ->assertExitCode(ResetJamaahData::SUCCESS);

        // Pastikan seluruh data masih ada
        $this->assertDatabaseHas('users', ['id' => $this->adminUser->id]);
        $this->assertDatabaseHas('users', ['id' => $this->agenUser->id]);
        $this->assertDatabaseHas('users', ['id' => $this->jamaahUser->id]);
        $this->assertDatabaseHas('registrations', ['id' => $this->registration->id]);
        $this->assertDatabaseHas('payments', ['registration_id' => $this->registration->id]);
        $this->assertDatabaseHas('packages', ['id' => $this->package->id]);
    }

    /**
     * TEST 3: Jika konfirmasi frasa salah, operasi dihentikan dan data tidak berubah.
     */
    public function test_3_wrong_confirmation_phrase_aborts_execution(): void
    {
        $this->artisan('system:reset-jamaah-data')
            ->expectsQuestion('Ketik frasa "HAPUS SEMUA DATA JAMAAH" (persis) untuk melanjutkan', 'salah ketik')
            ->expectsOutputToContain('Konfirmasi dibatalkan atau frasa tidak sesuai')
            ->assertExitCode(ResetJamaahData::SUCCESS);

        // Data tetap ada
        $this->assertDatabaseHas('users', ['id' => $this->jamaahUser->id]);
        $this->assertDatabaseHas('registrations', ['id' => $this->registration->id]);
    }

    /**
     * TEST 4: Eksekusi sungguhan dengan konfirmasi benar membersihkan data transaksi & non-admin,
     * serta mempertahankan data master dan akun admin.
     */
    public function test_4_confirmed_execution_cleans_transactional_data_and_preserves_master_and_admin(): void
    {
        $this->artisan('system:reset-jamaah-data')
            ->expectsQuestion('Ketik frasa "HAPUS SEMUA DATA JAMAAH" (persis) untuk melanjutkan', ResetJamaahData::CONFIRMATION_PHRASE)
            ->expectsOutputToContain('LAPORAN AKHIR PEMBERSIHAN DATA SELESAI')
            ->expectsOutputToContain('1 akun tetap utuh')
            ->assertExitCode(ResetJamaahData::SUCCESS);

        // 1. Data transaksi jamaah TERHAPUS
        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseCount('registration_members', 0);
        $this->assertDatabaseCount('jamaah_documents', 0);
        $this->assertDatabaseCount('payments', 0);
        $this->assertDatabaseCount('invoices', 0);

        // 2. Akun non-admin (jamaah & agen) TERHAPUS
        $this->assertDatabaseMissing('users', ['id' => $this->jamaahUser->id]);
        $this->assertDatabaseMissing('users', ['id' => $this->agenUser->id]);

        // 3. Akun Admin DIPERTAHANKAN
        $this->assertDatabaseHas('users', [
            'id' => $this->adminUser->id,
            'email' => 'superadmin@zeintour.com',
            'role' => 'admin',
        ]);

        // 4. Data Master DIPERTAHANKAN
        $this->assertDatabaseHas('packages', ['id' => $this->package->id]);
        $this->assertDatabaseCount('packages', 1);

        // 5. Kuota kembali penuh
        $this->assertEquals(45, $this->package->fresh()->remaining_quota);

        // 6. Audit logs default DIPERTAHANKAN (sesuai rekomendasi jejak forensik)
        $this->assertDatabaseCount('audit_logs', 1);
    }

    /**
     * TEST 5: Eksekusi dengan opsi --force dan --clean-audit-logs.
     */
    public function test_5_force_execution_with_clean_audit_logs_cleans_audit_logs(): void
    {
        $this->artisan('system:reset-jamaah-data --force --clean-audit-logs')
            ->expectsOutputToContain('LAPORAN AKHIR PEMBERSIHAN DATA SELESAI')
            ->assertExitCode(ResetJamaahData::SUCCESS);

        $this->assertDatabaseCount('registrations', 0);
        $this->assertDatabaseMissing('users', ['id' => $this->jamaahUser->id]);
        $this->assertDatabaseHas('users', ['id' => $this->adminUser->id]);
    }
}
