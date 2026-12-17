<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Penanda data dummy untuk fitur "Generate Data Dummy" (Developer Tools).
     *
     * Semua data yang dibuat oleh fitur dummy ditandai is_dummy = true sehingga
     * penghapusan hanya menyentuh data dummy dan tidak pernah menyentuh data
     * produksi/asli. Default false menjaga seluruh data lama tetap dianggap asli.
     *
     * Kolom tambahan pada registration_members menyimpan data jamaah yang belum
     * tersedia di skema lama (pekerjaan & ahli waris) tanpa membuat tabel baru.
     */
    public function up(): void
    {
        $tables = [
            'users',
            'packages',
            'package_variants',
            'hotels',
            'airlines',
            'registrations',
            'registration_members',
            'payments',
            'invoices',
            'jamaah_documents',
        ];

        foreach ($tables as $table) {
            if (!Schema::hasColumn($table, 'is_dummy')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->boolean('is_dummy')->default(false)->index();
                });
            }
        }

        Schema::table('registration_members', function (Blueprint $table) {
            if (!Schema::hasColumn('registration_members', 'occupation')) {
                $table->string('occupation', 100)->nullable()->after('marital_status');
            }
            if (!Schema::hasColumn('registration_members', 'heir_name')) {
                $table->string('heir_name', 150)->nullable()->after('occupation');
            }
            if (!Schema::hasColumn('registration_members', 'heir_relationship')) {
                $table->string('heir_relationship', 50)->nullable()->after('heir_name');
            }
            if (!Schema::hasColumn('registration_members', 'heir_phone')) {
                $table->string('heir_phone', 32)->nullable()->after('heir_relationship');
            }
        });
    }

    public function down(): void
    {
        Schema::table('registration_members', function (Blueprint $table) {
            foreach (['occupation', 'heir_name', 'heir_relationship', 'heir_phone'] as $column) {
                if (Schema::hasColumn('registration_members', $column)) {
                    $table->dropColumn($column);
                }
            }
        });

        $tables = [
            'users',
            'packages',
            'package_variants',
            'hotels',
            'airlines',
            'registrations',
            'registration_members',
            'payments',
            'invoices',
            'jamaah_documents',
        ];

        foreach ($tables as $table) {
            if (Schema::hasColumn($table, 'is_dummy')) {
                Schema::table($table, function (Blueprint $blueprint) {
                    $blueprint->dropColumn('is_dummy');
                });
            }
        }
    }
};
