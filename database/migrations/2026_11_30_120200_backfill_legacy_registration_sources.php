<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Rows that predate source tracking are inferred from their original creator.
        DB::table('registrations')
            ->whereIn('created_by', DB::table('users')->where('role', 'agen')->select('id'))
            ->update(['registration_source' => 'agen']);

        DB::table('registrations')
            ->whereIn('created_by', DB::table('users')->whereIn('role', ['admin', 'super_admin'])->select('id'))
            ->where('registration_source', 'website')
            ->update(['registration_source' => 'walk_in']);

        // Earlier migration assigned a rejected state to inactive legacy agents; their
        // historical inactive flag is independent from approval state.
        DB::table('users')->where('role', 'agen')
            ->where('agent_status', 'rejected')
            ->whereNull('agent_rejection_reason')
            ->update(['agent_status' => 'approved']);
    }

    public function down(): void
    {
        // Inferred historical source/status values are intentionally retained on rollback.
    }
};
