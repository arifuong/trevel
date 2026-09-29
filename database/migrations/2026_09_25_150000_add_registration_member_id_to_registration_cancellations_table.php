<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('registration_cancellations', function (Blueprint $table) {
            $table->foreignId('registration_member_id')
                ->nullable()
                ->after('registration_id')
                ->constrained('registration_members')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('registration_cancellations', function (Blueprint $table) {
            $table->dropConstrainedForeignId('registration_member_id');
        });
    }
};
