<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->change();
            $table->string('contact_email')->nullable()->after('user_id');
            $table->string('contact_phone', 32)->nullable()->after('contact_email');
        });

        Schema::table('registration_members', function (Blueprint $table) {
            $table->string('relationship')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('registrations')->whereNull('user_id')->exists()
            || DB::table('registration_members')->whereNull('relationship')->exists()) {
            throw new RuntimeException('Cannot roll back nullable manual registration fields while null values exist.');
        }

        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn(['contact_email', 'contact_phone']);
            $table->foreignId('user_id')->nullable(false)->change();
        });

        Schema::table('registration_members', function (Blueprint $table) {
            $table->string('relationship')->nullable(false)->change();
        });
    }
};
