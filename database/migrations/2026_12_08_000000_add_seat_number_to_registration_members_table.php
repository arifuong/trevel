<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Nomor seat manifest keberangkatan. Nullable agar data lama tetap aman.
     */
    public function up(): void
    {
        Schema::table('registration_members', function (Blueprint $table) {
            $table->string('seat_number', 30)->nullable()->after('no_passport');
        });
    }

    public function down(): void
    {
        Schema::table('registration_members', function (Blueprint $table) {
            $table->dropColumn('seat_number');
        });
    }
};
