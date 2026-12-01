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
            $table->foreignId('agent_id')->nullable()->after('created_by')->constrained('users')->nullOnDelete();
            $table->index(['agent_id', 'status']);
        });

        DB::table('registrations')
            ->join('users', 'users.id', '=', 'registrations.created_by')
            ->where('users.role', 'agen')
            ->update(['registrations.agent_id' => DB::raw('registrations.created_by')]);

        DB::table('registrations')
            ->join('users as jamaah', 'jamaah.id', '=', 'registrations.user_id')
            ->whereNotNull('jamaah.referred_by_agent_id')
            ->whereNull('registrations.agent_id')
            ->update(['registrations.agent_id' => DB::raw('jamaah.referred_by_agent_id')]);

        DB::table('registrations')->whereNotNull('agent_id')->update(['registration_source' => 'agen']);
    }

    public function down(): void
    {
        Schema::table('registrations', function (Blueprint $table) {
            $table->dropIndex(['agent_id', 'status']);
            $table->dropConstrainedForeignId('agent_id');
        });
    }
};
