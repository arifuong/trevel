<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('agent_code', 24)->nullable()->unique()->after('is_active');
            $table->string('agent_status', 20)->nullable()->after('agent_code');
            $table->text('agent_rejection_reason')->nullable()->after('agent_status');
            $table->timestamp('agent_approved_at')->nullable()->after('agent_rejection_reason');
            $table->foreignId('agent_approved_by')->nullable()->after('agent_approved_at')->constrained('users')->nullOnDelete();
            $table->foreignId('referred_by_agent_id')->nullable()->after('agent_approved_by')->constrained('users')->nullOnDelete();
        });

        Schema::table('registrations', function (Blueprint $table) {
            $table->string('registration_source', 24)->default('website')->after('created_by');
        });

        $sequence = 1;
        DB::table('users')->where('role', 'agen')->orderBy('id')->each(function ($agent) use (&$sequence) {
            DB::table('users')->where('id', $agent->id)->update([
                'agent_code' => 'ZEIN' . str_pad((string) $sequence++, 6, '0', STR_PAD_LEFT),
                'agent_status' => 'approved',
                'agent_approved_at' => $agent->created_at,
            ]);
        });
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropColumn('registration_source');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropConstrainedForeignId('referred_by_agent_id');
            $table->dropConstrainedForeignId('agent_approved_by');
            $table->dropUnique(['agent_code']);
            $table->dropColumn(['agent_code', 'agent_status', 'agent_rejection_reason', 'agent_approved_at']);
        });
    }
};
