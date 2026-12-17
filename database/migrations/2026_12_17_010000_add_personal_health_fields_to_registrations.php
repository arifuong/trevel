<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('registration_members', 'last_education')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->string('last_education', 50)->nullable()->after('marital_status');
            });
        }

        if (!Schema::hasColumn('registration_members', 'medical_conditions')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->json('medical_conditions')->nullable()->after('occupation');
            });
        }

        if (!Schema::hasColumn('registration_members', 'covid_vaccine_dose')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->string('covid_vaccine_dose', 30)->nullable()->after('medical_conditions');
            });
        }

        if (!Schema::hasColumn('registrations', 'agreement_accepted_at')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->timestamp('agreement_accepted_at')->nullable()->after('cancellation_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('registration_members', 'last_education')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->dropColumn('last_education');
            });
        }

        if (Schema::hasColumn('registration_members', 'medical_conditions')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->dropColumn('medical_conditions');
            });
        }

        if (Schema::hasColumn('registration_members', 'covid_vaccine_dose')) {
            Schema::table('registration_members', function (Blueprint $table) {
                $table->dropColumn('covid_vaccine_dose');
            });
        }

        if (Schema::hasColumn('registrations', 'agreement_accepted_at')) {
            Schema::table('registrations', function (Blueprint $table) {
                $table->dropColumn('agreement_accepted_at');
            });
        }
    }
};
