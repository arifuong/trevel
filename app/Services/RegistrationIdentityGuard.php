<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\RegistrationMember;
use Illuminate\Validation\ValidationException;

class RegistrationIdentityGuard
{
    public function assertUniqueForDeparture(array $members, int $packageId, ?int $variantId): void
    {
        $niks = [];
        $passports = [];

        foreach ($members as $index => $member) {
            $nik = trim((string) ($member['nik'] ?? ''));
            $passport = strtoupper(trim((string) ($member['no_passport'] ?? '')));

            if ($nik !== '' && isset($niks[$nik])) {
                throw ValidationException::withMessages(["members.{$index}.nik" => 'NIK yang sama muncul lebih dari sekali pada formulir ini.']);
            }
            if ($passport !== '' && isset($passports[$passport])) {
                throw ValidationException::withMessages(["members.{$index}.no_passport" => 'Nomor paspor yang sama muncul lebih dari sekali pada formulir ini.']);
            }
            $niks[$nik] = true;
            if ($passport !== '') {
                $passports[$passport] = true;
            }

            $duplicate = RegistrationMember::query()
                ->where(function ($query) use ($nik, $passport) {
                    if ($nik !== '') {
                        $query->where('nik', $nik);
                    }
                    if ($passport !== '') {
                        $method = $nik !== '' ? 'orWhere' : 'where';
                        $query->{$method}('no_passport', $passport);
                    }
                })
                ->whereHas('registration', function ($query) use ($packageId, $variantId) {
                    $query->where('package_id', $packageId)
                        ->where('package_variant_id', $variantId)
                        ->whereNotIn('status', [Registration::STATUS_DIBATALKAN, Registration::STATUS_SELESAI])
                        ->where(function ($query) {
                            $query->whereNull('cancellation_status')
                                ->orWhere('cancellation_status', '!=', 'approved');
                        });
                })
                ->whereDoesntHave('cancellations', fn ($query) => $query->where('status', 'approved'))
                ->exists();

            if ($duplicate) {
                throw ValidationException::withMessages([
                    "members.{$index}.nik" => 'Jamaah dengan NIK atau nomor paspor ini sudah terdaftar aktif pada jadwal tersebut.',
                ]);
            }
        }
    }
}
