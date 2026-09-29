<?php

namespace App\Policies;

use App\Models\Registration;
use App\Models\User;

class RegistrationPolicy
{
    /**
     * Agen hanya boleh melihat booking yang dia sendiri buat (created_by).
     * Admin boleh melihat semua.
     */
    public function view(User $user, Registration $registration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgen()) {
            return (int) $registration->created_by === (int) $user->id;
        }

        // Jamaah: hanya pemilik pendaftaran
        return (int) $registration->user_id === (int) $user->id;
    }

    /**
     * Hanya admin yang boleh mengupdate/verifikasi/delete.
     */
    public function update(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }

    public function verify(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }

    public function delete(User $user, Registration $registration): bool
    {
        return $user->isAdmin();
    }

    /**
     * Hak akses mencatat / mengunggah bukti pembayaran.
     * Admin: bisa untuk semua booking.
     * Agen: HANYA untuk booking yang dia buat sendiri (created_by).
     */
    public function recordPayment(User $user, Registration $registration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgen()) {
            return (int) $registration->created_by === (int) $user->id;
        }

        return false;
    }

    /**
     * Hak akses mengunggah / mengunggah ulang dokumen pendaftaran.
     * Admin: bisa untuk semua booking.
     * Agen: HANYA untuk booking yang dia buat sendiri (created_by).
     * Jamaah: HANYA untuk booking miliknya sendiri (user_id).
     */
    public function uploadDocument(User $user, Registration $registration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgen()) {
            return (int) $registration->created_by === (int) $user->id;
        }

        return (int) $registration->user_id === (int) $user->id;
    }

    /**
     * Hak akses mengajukan pembatalan pendaftaran (seluruh booking maupun anggota tertentu).
     * Admin: bisa untuk semua booking.
     * Agen: HANYA untuk booking yang dia buat sendiri (created_by).
     * Jamaah: HANYA untuk booking miliknya sendiri (user_id).
     */
    public function requestCancellation(User $user, Registration $registration): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($user->isAgen()) {
            return (int) $registration->created_by === (int) $user->id;
        }

        return (int) $registration->user_id === (int) $user->id;
    }
}
