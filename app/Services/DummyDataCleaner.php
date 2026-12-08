<?php

namespace App\Services;

use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * Menghapus HANYA data dummy yang dibuat oleh DummyReportSeeder.
 *
 * Penanda data dummy:
 * - users.email berakhiran @dummy.test
 * - users.agent_code berawalan DUM
 * - packages.name berawalan [DUMMY]
 * - file fisik berada di folder dummy-report pada disk public
 *
 * Tabel agent_commissions TIDAK disentuh sama sekali.
 */
class DummyDataCleaner
{
    public const EMAIL_SUFFIX = '@dummy.test';
    public const AGENT_CODE_PREFIX = 'DUM';
    public const PACKAGE_PREFIX = '[DUMMY]';
    public const FILE_DIRECTORY = 'dummy-report';

    /**
     * @return array<string,int>
     */
    public function purge(): array
    {
        $dummyUsers = User::query()
            ->where('email', 'like', '%' . self::EMAIL_SUFFIX)
            ->orWhere('agent_code', 'like', self::AGENT_CODE_PREFIX . '%')
            ->pluck('id');

        $registrationIds = Registration::query()
            ->whereIn('user_id', $dummyUsers)
            ->orWhereIn('agent_id', $dummyUsers)
            ->orWhereIn('created_by', $dummyUsers)
            ->pluck('id');

        $memberIds = RegistrationMember::query()
            ->whereIn('registration_id', $registrationIds)
            ->pluck('id');

        $packageIds = Package::query()
            ->where('name', 'like', self::PACKAGE_PREFIX . '%')
            ->pluck('id');

        $stats = [
            'registrations' => $registrationIds->count(),
            'members' => $memberIds->count(),
            'users' => $dummyUsers->count(),
            'packages' => $packageIds->count(),
        ];

        DB::transaction(function () use ($dummyUsers, $registrationIds, $memberIds, $packageIds) {
            if ($memberIds->isNotEmpty()) {
                DB::table('document_verification_histories')
                    ->whereIn('registration_member_id', $memberIds)
                    ->delete();
                DB::table('jamaah_documents')
                    ->whereIn('registration_member_id', $memberIds)
                    ->delete();
            }

            if ($registrationIds->isNotEmpty()) {
                DB::table('registration_cancellations')
                    ->whereIn('registration_id', $registrationIds)
                    ->delete();
                DB::table('payments')
                    ->whereIn('registration_id', $registrationIds)
                    ->delete();
                DB::table('invoices')
                    ->whereIn('registration_id', $registrationIds)
                    ->delete();
                DB::table('registration_members')
                    ->whereIn('registration_id', $registrationIds)
                    ->delete();
                DB::table('registrations')
                    ->whereIn('id', $registrationIds)
                    ->delete();
            }

            if ($dummyUsers->isNotEmpty()) {
                // Lepaskan referensi sebelum akun dummy dihapus.
                DB::table('users')
                    ->whereIn('referred_by_agent_id', $dummyUsers)
                    ->update(['referred_by_agent_id' => null]);
                DB::table('users')
                    ->whereIn('agent_approved_by', $dummyUsers)
                    ->update(['agent_approved_by' => null]);
                DB::table('sessions')
                    ->whereIn('user_id', $dummyUsers)
                    ->delete();
                DB::table('users')
                    ->whereIn('id', $dummyUsers)
                    ->delete();
            }

            $packageIds = Package::query()
                ->where('name', 'like', self::PACKAGE_PREFIX . '%')
                ->pluck('id');

            $packageIds = Package::query()
                ->where('name', 'like', self::PACKAGE_PREFIX . '%')
                ->pluck('id');

            if ($packageIds->isNotEmpty()) {
                // Variant, harga, pivot maskapai, dan foto ikut terhapus via cascade.
                DB::table('packages')->whereIn('id', $packageIds)->delete();
            }
        });

        Storage::disk('public')->deleteDirectory(self::FILE_DIRECTORY);

        return $stats;
    }
}
