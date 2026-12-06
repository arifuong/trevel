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

        // Alias dari subquery tidak bisa dirujuk langsung di klausa SET pada
        // MySQL/SQLite, jadi salin per jamaah lewat query builder portabel.
        DB::table('users')
            ->whereNotNull('referred_by_agent_id')
            ->select('id', 'referred_by_agent_id')
            ->orderBy('id')
            ->chunkById(500, function ($jamaah) {
                foreach ($jamaah as $row) {
                    DB::table('registrations')
                        ->where('user_id', $row->id)
                        ->whereNull('agent_id')
                        ->update(['agent_id' => $row->referred_by_agent_id]);
                }
            }, 'id');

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
