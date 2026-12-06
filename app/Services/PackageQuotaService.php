<?php

namespace App\Services;

use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Menghitung pemakaian kuota secara agregat untuk kebutuhan tampilan.
 *
 * Hasil perhitungan hanya disimpan sebagai override pada instance model yang
 * sedang dirender (tidak masuk cache dan tidak lintas request). Jalur validasi
 * dan penyimpanan wajib memanggil getRemainingQuota() pada model baru agar
 * selalu membaca data terbaru dari database.
 */
class PackageQuotaService
{
    /**
     * Isi override jumlah jamaah aktif untuk paket-paket yang sudah memuat relasi varian.
     */
    public function applyToPackages(Collection $packages): void
    {
        $variants = collect();

        foreach ($packages as $package) {
            if (! $package->relationLoaded('variants')) {
                continue;
            }

            $variants = $variants->merge(
                $package->variants->where('status', '!=', PackageVariant::STATUS_NONAKTIF)
            );
        }

        $this->applyToVariants($variants);

        // Paket tanpa varian aktif memakai hitungan kuota di level paket.
        $fallbackPackages = $packages->filter(function (Package $package) {
            return $package->relationLoaded('variants')
                && $package->variants->where('status', '!=', PackageVariant::STATUS_NONAKTIF)->isEmpty();
        });

        $counts = $this->activePaxCountsByPackage($fallbackPackages->pluck('id')->all());

        foreach ($fallbackPackages as $package) {
            $package->setActivePaxCountOverride($counts[$package->id] ?? 0);
        }
    }

    /**
     * Isi override jumlah jamaah aktif untuk sekumpulan varian.
     */
    public function applyToVariants(iterable $variants): void
    {
        $variants = collect($variants);
        $ids = $variants->pluck('id')->filter()->unique()->values()->all();
        $counts = $this->activePaxCountsByVariant($ids);

        foreach ($variants as $variant) {
            $variant->setActivePaxCountOverride($counts[$variant->id] ?? 0);
        }
    }

    /**
     * @param  array<int, int|string>  $variantIds
     * @return array<int, int>
     */
    public function activePaxCountsByVariant(array $variantIds): array
    {
        if ($variantIds === []) {
            return [];
        }

        return $this->activePaxCountsBaseQuery()
            ->whereIn('r.package_variant_id', $variantIds)
            ->groupBy('r.package_variant_id')
            ->select('r.package_variant_id as id', DB::raw('count(*) as aggregate'))
            ->pluck('aggregate', 'id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    /**
     * @param  array<int, int|string>  $packageIds
     * @return array<int, int>
     */
    public function activePaxCountsByPackage(array $packageIds): array
    {
        if ($packageIds === []) {
            return [];
        }

        return $this->activePaxCountsBaseQuery()
            ->whereIn('r.package_id', $packageIds)
            ->groupBy('r.package_id')
            ->select('r.package_id as id', DB::raw('count(*) as aggregate'))
            ->pluck('aggregate', 'id')
            ->map(fn ($count) => (int) $count)
            ->all();
    }

    /**
     * Aturan yang sama dengan RegistrationMember::whereHas('registration')
     * + whereDoesntHave('cancellations'): status registrasi bukan dibatalkan,
     * cancellation_status bukan approved, dan tidak punya pengajuan pembatalan approved.
     */
    private function activePaxCountsBaseQuery()
    {
        return DB::table('registration_members as rm')
            ->join('registrations as r', 'r.id', '=', 'rm.registration_id')
            ->where('r.status', '!=', Registration::STATUS_DIBATALKAN)
            ->where(function ($query) {
                $query->whereNull('r.cancellation_status')
                    ->orWhere('r.cancellation_status', '!=', RegistrationCancellation::STATUS_APPROVED);
            })
            ->whereNotExists(function ($query) {
                $query->select(DB::raw(1))
                    ->from('registration_cancellations as rc')
                    ->whereColumn('rc.registration_member_id', 'rm.id')
                    ->where('rc.status', RegistrationCancellation::STATUS_APPROVED);
            });
    }
}
