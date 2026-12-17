<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penanda dummy untuk tabel riwayat verifikasi dokumen dan pembatalan.
     * Data ini selalu terkait pendaftaran/anggota dummy, namun penanda eksplisit
     * memudahkan audit dan pembersihan yang aman.
     */
    public function up(): void
    {
        foreach (['document_verification_histories', 'registration_cancellations'] as $table) {
            if (Schema::hasTable($table) && !Schema::hasColumn($table, 'is_dummy')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->boolean('is_dummy')->default(false)->index();
                });
            }
        }
    }

    public function down(): void
    {
        foreach (['document_verification_histories', 'registration_cancellations'] as $table) {
            if (Schema::hasColumn($table, 'is_dummy')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropColumn('is_dummy');
                });
            }
        }
    }
};
