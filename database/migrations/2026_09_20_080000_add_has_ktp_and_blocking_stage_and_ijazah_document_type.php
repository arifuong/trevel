<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Revisi Sistem Dokumen Jamaah:
     * 1. Tambah kolom `has_ktp` pada `registration_members` (boolean, default true)
     * 2. Tambah kolom `blocking_stage` pada `document_types` ('tahap_1' atau 'tahap_7')
     * 3. Tambah document_type baru: Ijazah (code: IJAZAH)
     * 4. Update blocking_stage untuk semua document_types yang sudah ada
     * 5. Update Paspor & Buku Nikah menjadi blocking_stage = 'tahap_7'
     */
    public function up(): void
    {
        // 1. Tambah kolom has_ktp pada registration_members
        if (!Schema::hasColumn('registration_members', 'has_ktp')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->boolean('has_ktp')->default(true)->after('relationship');
            });
        }

        // 2. Tambah kolom blocking_stage pada document_types
        if (!Schema::hasColumn('document_types', 'blocking_stage')) {
            Schema::table('document_types', function (Blueprint $table) {
                $table->string('blocking_stage', 20)->default('tahap_1')->after('phase');
            });
        }

        // 3. Tambah document_type baru: Ijazah (jika belum ada)
        $now = now();
        DB::table('document_types')->updateOrInsert(
            ['code' => 'IJAZAH'],
            [
                'name' => 'Ijazah (Pengganti Akta Kelahiran)',
                'code' => 'IJAZAH',
                'phase' => 'awal',
                'blocking_stage' => 'tahap_1',
                'is_required' => false,
                'description' => 'Ijazah terakhir sebagai cadangan pengganti Akta Kelahiran bagi jamaah yang tidak memiliki KTP dan Akta Kelahiran.',
                'allowed_mimes' => 'jpg,jpeg,png,webp,pdf',
                'max_size_kb' => 10240,
                'created_at' => $now,
                'updated_at' => $now,
            ]
        );

        // 4. Update blocking_stage untuk semua document_types yang sudah ada
        // KELOMPOK A (tahap_1): KTP, KK, AKTA_LAHIR, IJAZAH
        DB::table('document_types')
            ->whereIn('code', ['KTP', 'KK', 'AKTA_LAHIR', 'IJAZAH'])
            ->update(['blocking_stage' => 'tahap_1']);

        // KELOMPOK B (tahap_7): PASPOR, BUKU_NIKAH, VISA, VAKSIN_MENINGITIS, FOTO_VISA
        DB::table('document_types')
            ->whereIn('code', ['PASPOR', 'BUKU_NIKAH', 'VISA', 'VAKSIN_MENINGITIS', 'FOTO_VISA'])
            ->update(['blocking_stage' => 'tahap_7']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Hapus kolom has_ktp
        if (Schema::hasColumn('registration_members', 'has_ktp')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->dropColumn('has_ktp');
            });
        }

        // Hapus kolom blocking_stage
        if (Schema::hasColumn('document_types', 'blocking_stage')) {
            Schema::table('document_types', function (Blueprint $table) {
                $table->dropColumn('blocking_stage');
            });
        }

        // Hapus document_type Ijazah
        DB::table('document_types')->where('code', 'IJAZAH')->delete();
    }
};
