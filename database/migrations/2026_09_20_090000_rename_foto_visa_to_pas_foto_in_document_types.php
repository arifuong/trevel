<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * Rename jenis dokumen "Foto Visa" (code: FOTO_VISA) menjadi "Pas Foto" (code: PAS_FOTO)
     * secara aman tanpa menghapus record (menjaga integritas relasi foreign key pada jamaah_documents).
     * Update description dengan ketentuan dinamis yang dapat disesuaikan oleh Admin.
     */
    public function up(): void
    {
        $defaultDescription = 'Pas foto terbaru dengan ketentuan ukuran dan latar belakang (background) sesuai panduan PT Zein International.';

        // Cek apakah jenis FOTO_VISA ada, jika ada ubah nama, code, dan description-nya
        $existing = DB::table('document_types')->where('code', 'FOTO_VISA')->first();

        if ($existing) {
            DB::table('document_types')
                ->where('id', $existing->id)
                ->update([
                    'name'           => 'Pas Foto',
                    'code'           => 'PAS_FOTO',
                    'description'    => $defaultDescription,
                    'blocking_stage' => 'tahap_7',
                    'updated_at'     => now(),
                ]);
        } else {
            // Jika belum ada PAS_FOTO, buat baru atau pastikan ada
            DB::table('document_types')->updateOrInsert(
                ['code' => 'PAS_FOTO'],
                [
                    'name'           => 'Pas Foto',
                    'code'           => 'PAS_FOTO',
                    'phase'          => 'keberangkatan',
                    'blocking_stage' => 'tahap_7',
                    'is_required'    => true,
                    'description'    => $defaultDescription,
                    'allowed_mimes'  => 'jpg,jpeg,png,webp',
                    'max_size_kb'    => 10240,
                    'created_at'     => now(),
                    'updated_at'     => now(),
                ]
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('document_types')
            ->where('code', 'PAS_FOTO')
            ->update([
                'name'        => 'Foto Visa',
                'code'        => 'FOTO_VISA',
                'description' => 'Pas foto khusus visa ukuran 4x6 latar belakang putih/biru, fokus wajah 80%, pakaian kontras, tanpa kacamata.',
                'updated_at'  => now(),
            ]);
    }
};
