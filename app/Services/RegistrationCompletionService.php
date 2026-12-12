<?php

namespace App\Services;

use App\Models\Registration;

/**
 * Validasi kelayakan sebuah pendaftaran untuk ditandai "Selesai" (Tahap 9).
 *
 * Seluruh aturan dokumen & pembayaran berasal dari DocumentReadinessService
 * (yang bersumber dari DocumentRequirementService). Kelas ini hanya menambah
 * syarat transisi status: hanya "berangkat" yang boleh menjadi "selesai".
 */
class RegistrationCompletionService
{
    public function __construct(
        protected DocumentReadinessService $readinessService
    ) {}

    /**
     * @return array{eligible: bool, blockers: array<int, string>}
     */
    public function validate(Registration $registration, bool $lock = false, bool $useLoadedRelations = true): array
    {
        $readiness = $this->readinessService->registrationReadiness(
            $registration,
            requireBerangkat: true,
            lock: $lock,
            useLoadedRelations: $useLoadedRelations
        );

        return [
            'eligible' => $readiness['is_eligible_to_complete'],
            'blockers' => $readiness['blockers'],
        ];
    }

    /**
     * Validasi syarat data (tanpa syarat status), dipakai juga untuk audit data lama.
     *
     * @return array<int, string>
     */
    public function validateRequirements(Registration $registration, bool $lock = false, bool $useLoadedRelations = true): array
    {
        $readiness = $this->readinessService->registrationReadiness(
            $registration,
            requireBerangkat: false,
            lock: $lock,
            useLoadedRelations: $useLoadedRelations
        );

        return $readiness['blockers'];
    }

    /**
     * Ringkasan singkat untuk ditampilkan di UI.
     *
     * @return array{eligible: bool, blockers: array<int, string>}
     */
    public function summary(Registration $registration): array
    {
        return $this->validate($registration);
    }
}
