<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Pembayaran tunai (cash) dicatat langsung oleh Admin tanpa bukti transfer,
     * sehingga kolom proof_file harus boleh kosong. Pembayaran transfer tetap
     * wajib menyertakan bukti pada validasi aplikasi.
     */
    public function up(): void
    {
        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_file')->nullable()->change();
        });
    }

    public function down(): void
    {
        // Isi nilai kosong agar rollback ke NOT NULL tidak gagal karena data lama.
        DB::table('payments')->whereNull('proof_file')->update(['proof_file' => '']);

        Schema::table('payments', function (Blueprint $table) {
            $table->string('proof_file')->nullable(false)->change();
        });
    }
};
