<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Better Auth owns its own tables because its core schema is not
     * compatible with Laravel's `users` table (string ids, boolean
     * emailVerified, credential passwords stored in a separate account row).
     *
     * The existing `users` table is deliberately left untouched so every
     * legacy account, role, registration and profile keeps working.
     *
     * Legacy rows are mirrored here (user + credential account) so old
     * passwords (bcrypt $2y$ hashes) can still be verified by Better Auth.
     */
    public function up(): void
    {
        if (!Schema::hasTable('auth_users')) {
            Schema::create('auth_users', function (Blueprint $table) {
                $table->string('id', 64)->primary();
                $table->string('name');
                $table->string('email')->unique();
                $table->boolean('emailVerified')->default(false);
                $table->string('image')->nullable();
                $table->string('phone')->nullable();
                $table->timestamp('createdAt')->nullable();
                $table->timestamp('updatedAt')->nullable();
            });
        }

        if (!Schema::hasTable('auth_sessions')) {
            Schema::create('auth_sessions', function (Blueprint $table) {
                $table->string('id', 64)->primary();
                $table->timestamp('expiresAt');
                $table->string('token')->unique();
                $table->timestamp('createdAt')->nullable();
                $table->timestamp('updatedAt')->nullable();
                $table->string('ipAddress')->nullable();
                $table->text('userAgent')->nullable();
                $table->string('userId', 64);
                $table->index('userId');
                $table->foreign('userId')
                    ->references('id')
                    ->on('auth_users')
                    ->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('auth_accounts')) {
            Schema::create('auth_accounts', function (Blueprint $table) {
                $table->string('id', 64)->primary();
                $table->string('accountId');
                $table->string('providerId');
                $table->string('userId', 64);
                $table->text('accessToken')->nullable();
                $table->text('refreshToken')->nullable();
                $table->text('idToken')->nullable();
                $table->timestamp('accessTokenExpiresAt')->nullable();
                $table->timestamp('refreshTokenExpiresAt')->nullable();
                $table->string('scope')->nullable();
                $table->string('password')->nullable();
                $table->timestamp('createdAt')->nullable();
                $table->timestamp('updatedAt')->nullable();
                $table->index('userId');
                $table->unique(['providerId', 'accountId']);
                $table->foreign('userId')
                    ->references('id')
                    ->on('auth_users')
                    ->cascadeOnDelete();
            });
        }

        if (!Schema::hasTable('auth_verifications')) {
            Schema::create('auth_verifications', function (Blueprint $table) {
                $table->string('id', 64)->primary();
                $table->string('identifier')->index();
                $table->text('value');
                $table->timestamp('expiresAt');
                $table->timestamp('createdAt')->nullable();
                $table->timestamp('updatedAt')->nullable();
            });
        }

        $this->backfillLegacyUsers();
    }

    /**
     * Mirror existing Laravel users into Better Auth tables.
     * Idempotent: re-running the migration never duplicates rows.
     */
    private function backfillLegacyUsers(): void
    {
        if (!Schema::hasTable('users')) {
            return;
        }

        DB::table('users')
            ->select(['id', 'name', 'email', 'phone', 'password', 'email_verified_at', 'avatar', 'created_at', 'updated_at'])
            ->orderBy('id')
            ->chunkById(200, function ($users) {
                foreach ($users as $user) {
                    if (empty($user->email)) {
                        continue;
                    }

                    $authUserId = 'legacy-' . $user->id;
                    $now = now();

                    $existing = DB::table('auth_users')->where('email', $user->email)->first();

                    if ($existing) {
                        DB::table('auth_users')
                            ->where('id', $existing->id)
                            ->update([
                                'name' => $user->name,
                                'phone' => $user->phone,
                                'image' => $user->avatar,
                                'updatedAt' => $now,
                            ]);

                        $authUserId = $existing->id;
                    } else {
                        DB::table('auth_users')->insert([
                            'id' => $authUserId,
                            'name' => $user->name,
                            'email' => $user->email,
                            'emailVerified' => $user->email_verified_at !== null,
                            'image' => $user->avatar,
                            'phone' => $user->phone,
                            'createdAt' => $user->created_at ?? $now,
                            'updatedAt' => $user->updated_at ?? $now,
                        ]);
                    }

                    if (empty($user->password)) {
                        continue;
                    }

                    $hasCredential = DB::table('auth_accounts')
                        ->where('userId', $authUserId)
                        ->where('providerId', 'credential')
                        ->exists();

                    if (!$hasCredential) {
                        DB::table('auth_accounts')->insert([
                            'id' => 'cred-' . $user->id,
                            'accountId' => $authUserId,
                            'providerId' => 'credential',
                            'userId' => $authUserId,
                            'password' => $user->password,
                            'createdAt' => $user->created_at ?? $now,
                            'updatedAt' => $user->updated_at ?? $now,
                        ]);
                    }
                }
            }, 'id');
    }

    public function down(): void
    {
        Schema::dropIfExists('auth_verifications');
        Schema::dropIfExists('auth_accounts');
        Schema::dropIfExists('auth_sessions');
        Schema::dropIfExists('auth_users');
    }
};
