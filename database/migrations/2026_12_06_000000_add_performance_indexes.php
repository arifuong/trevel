<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Menambahkan index untuk kolom yang sering dipakai pada filter/sort laporan,
 * dashboard, dan katalog. Penambahan bersifat idempotent: index yang sudah ada
 * (baik dengan nama sama maupun kombinasi kolom sama) akan dilewati.
 */
return new class extends Migration
{
    public function up(): void
    {
        // registrations
        $this->addIndex('registrations', ['status'], 'registrations_status_idx');
        $this->addIndex('registrations', ['cancellation_status'], 'registrations_cancel_status_idx');
        $this->addIndex('registrations', ['created_at'], 'registrations_created_at_idx');
        $this->addIndex('registrations', ['package_id', 'status'], 'registrations_package_status_idx');
        if (Schema::hasColumn('registrations', 'agent_id')) {
            $this->addIndex('registrations', ['agent_id', 'created_at'], 'registrations_agent_created_idx');
        }

        // registration_members
        $this->addIndex('registration_members', ['document_status'], 'reg_members_doc_status_idx');
        $this->addIndex('registration_members', ['created_at'], 'reg_members_created_at_idx');
        $this->addIndex('registration_members', ['registration_id', 'document_status'], 'reg_members_reg_doc_idx');

        // payments
        $this->addIndex('payments', ['status'], 'payments_status_idx');
        $this->addIndex('payments', ['verified_at'], 'payments_verified_at_idx');
        $this->addIndex('payments', ['registration_id', 'status'], 'payments_reg_status_idx');

        // invoices
        $this->addIndex('invoices', ['remaining_balance'], 'invoices_remaining_idx');
        $this->addIndex('invoices', ['due_date'], 'invoices_due_date_idx');

        // packages & variants
        $this->addIndex('packages', ['status', 'departure_date'], 'packages_status_departure_idx');
        $this->addIndex('package_variants', ['package_id', 'status', 'sort_order'], 'variants_pkg_status_sort_idx');

        // galleries
        $this->addIndex('galleries', ['is_active', 'sort_order'], 'galleries_active_sort_idx');
        $this->addIndex('galleries', ['is_profile_hero', 'type', 'is_active'], 'galleries_profile_idx');

        // users
        $this->addIndex('users', ['role', 'is_active'], 'users_role_active_idx');
        if (Schema::hasColumn('users', 'agent_status')) {
            $this->addIndex('users', ['agent_status'], 'users_agent_status_idx');
        }

        // registration_cancellations
        $this->addIndex('registration_cancellations', ['status'], 'cancellations_status_idx');
        $this->addIndex('registration_cancellations', ['registration_member_id', 'status'], 'cancellations_member_status_idx');
    }

    public function down(): void
    {
        $this->dropIndex('registrations', 'registrations_status_idx');
        $this->dropIndex('registrations', 'registrations_cancel_status_idx');
        $this->dropIndex('registrations', 'registrations_created_at_idx');
        $this->dropIndex('registrations', 'registrations_package_status_idx');
        $this->dropIndex('registrations', 'registrations_agent_created_idx');

        $this->dropIndex('registration_members', 'reg_members_doc_status_idx');
        $this->dropIndex('registration_members', 'reg_members_created_at_idx');
        $this->dropIndex('registration_members', 'reg_members_reg_doc_idx');

        $this->dropIndex('payments', 'payments_status_idx');
        $this->dropIndex('payments', 'payments_verified_at_idx');
        $this->dropIndex('payments', 'payments_reg_status_idx');

        $this->dropIndex('invoices', 'invoices_remaining_idx');
        $this->dropIndex('invoices', 'invoices_due_date_idx');

        $this->dropIndex('packages', 'packages_status_departure_idx');
        $this->dropIndex('package_variants', 'variants_pkg_status_sort_idx');

        $this->dropIndex('galleries', 'galleries_active_sort_idx');
        $this->dropIndex('galleries', 'galleries_profile_idx');

        $this->dropIndex('users', 'users_role_active_idx');
        $this->dropIndex('users', 'users_agent_status_idx');

        $this->dropIndex('registration_cancellations', 'cancellations_status_idx');
        $this->dropIndex('registration_cancellations', 'cancellations_member_status_idx');
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function addIndex(string $table, array $columns, string $name): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return;
            }
        }

        if ($this->indexExists($table, $name, $columns)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $name) {
            $blueprint->index($columns, $name);
        });
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function indexExists(string $table, string $name, array $columns): bool
    {
        foreach (Schema::getIndexes($table) as $index) {
            if (($index['name'] ?? null) === $name) {
                return true;
            }

            if (($index['columns'] ?? []) === $columns) {
                return true;
            }
        }

        return false;
    }

    private function dropIndex(string $table, string $name): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        foreach (Schema::getIndexes($table) as $index) {
            if (($index['name'] ?? null) === $name) {
                Schema::table($table, function (Blueprint $blueprint) use ($name) {
                    $blueprint->dropIndex($name);
                });

                return;
            }
        }
    }
};
