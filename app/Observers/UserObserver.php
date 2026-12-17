<?php

namespace App\Observers;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

/**
 * Keeps Better Auth's identity tables in sync with Laravel's `users` table.
 *
 * The existing application (admin panel, seeder, password reset, profile
 * settings) still writes to `users`. This observer mirrors those writes so
 * Better Auth can always verify the same credentials without changing any of
 * the business logic.
 */
class UserObserver
{
    public function created(User $user): void
    {
        if (!$this->authTablesReady() || !$user->email) {
            return;
        }

        $now = now();

        $authUserId = DB::table('auth_users')->where('email', $user->email)->value('id');

        if ($authUserId) {
            // Better Auth already created this identity (email/password or
            // Google sign-up). Only enrich the profile data.
            DB::table('auth_users')
                ->where('id', $authUserId)
                ->update([
                    'name' => $user->name,
                    'phone' => $user->phone,
                    'image' => $user->avatar,
                    'updatedAt' => $now,
                ]);
        } else {
            $authUserId = (string) Str::uuid();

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

        if (!empty($user->password)) {
            // Never overwrite a credential that Better Auth already created
            // (email/password sign-up or Google sign-in). Only fill in a
            // missing credential for users created outside Better Auth.
            $hasCredential = DB::table('auth_accounts')
                ->where('userId', $authUserId)
                ->where('providerId', 'credential')
                ->exists();

            if (!$hasCredential) {
                $this->upsertCredential($authUserId, $user->password, $now);
            }
        }
    }

    public function updated(User $user): void
    {
        if (!$this->authTablesReady()) {
            return;
        }

        $originalEmail = $user->getOriginal('email');
        $currentEmail = $user->email;

        $authUser = DB::table('auth_users')
            ->where('email', $originalEmail ?: $currentEmail)
            ->first();

        if (!$authUser && $originalEmail !== $currentEmail) {
            $authUser = DB::table('auth_users')->where('email', $currentEmail)->first();
        }

        if (!$authUser) {
            // User predates the Better Auth integration: mirror it now.
            $this->created($user->refresh());
            return;
        }

        $dirty = [
            'updatedAt' => now(),
        ];

        if ($user->isDirty('name')) {
            $dirty['name'] = $user->name;
        }

        if ($user->isDirty('email')) {
            $dirty['email'] = $user->email;
        }

        if ($user->isDirty('phone')) {
            $dirty['phone'] = $user->phone;
        }

        if ($user->isDirty('avatar')) {
            $dirty['image'] = $user->avatar;
        }

        if ($user->isDirty('email_verified_at')) {
            $dirty['emailVerified'] = $user->email_verified_at !== null;
        }

        DB::table('auth_users')->where('id', $authUser->id)->update($dirty);

        if ($user->wasChanged('password') && !empty($user->password)) {
            $this->upsertCredential($authUser->id, $user->password, now());
        }
    }

    public function deleted(User $user): void
    {
        if (!$this->authTablesReady() || !$user->email) {
            return;
        }

        DB::table('auth_users')->where('email', $user->email)->delete();
    }

    private function upsertCredential(string $authUserId, string $passwordHash, $now): void
    {
        $account = DB::table('auth_accounts')
            ->where('userId', $authUserId)
            ->where('providerId', 'credential')
            ->first();

        if ($account) {
            DB::table('auth_accounts')
                ->where('id', $account->id)
                ->update([
                    'password' => $passwordHash,
                    'updatedAt' => $now,
                ]);

            return;
        }

        DB::table('auth_accounts')->insert([
            'id' => (string) Str::uuid(),
            'accountId' => $authUserId,
            'providerId' => 'credential',
            'userId' => $authUserId,
            'password' => $passwordHash,
            'createdAt' => $now,
            'updatedAt' => $now,
        ]);
    }

    private function authTablesReady(): bool
    {
        return Schema::hasTable('auth_users') && Schema::hasTable('auth_accounts');
    }
}
