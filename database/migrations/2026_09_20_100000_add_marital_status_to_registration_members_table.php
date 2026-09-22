<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom marital_status pada registration_members
        if (!Schema::hasColumn('registration_members', 'marital_status')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->string('marital_status', 30)->default('belum_menikah')->after('gender');
            });
        }

        // 2. Sinkronisasi data lama: jika hubungan keluarga suami atau istri, set marital_status = 'menikah'
        DB::table('registration_members')
            ->whereIn('relationship', ['suami', 'istri'])
            ->update(['marital_status' => 'menikah']);

        // 3. Perbarui deskripsi master DocumentType BUKU_NIKAH agar sesuai aturan status pernikahan
        DB::table('document_types')
            ->where('code', 'BUKU_NIKAH')
            ->update([
                'description' => 'Buku nikah bagi calon jamaah yang berstatus menikah.',
                'updated_at' => now(),
            ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('registration_members', 'marital_status')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->dropColumn('marital_status');
            });
        }

        DB::table('document_types')
            ->where('code', 'BUKU_NIKAH')
            ->update([
                'description' => 'Buku nikah bagi pendaftar suami-istri.',
                'updated_at' => now(),
            ]);
    }
};
