<?php

namespace App\Models;

/**
 * Alias model untuk RegistrationMember (Jamaah dalam pendaftaran/booking).
 * Disediakan untuk kompatibilitas semantik dengan spesifikasi BookingJamaah.
 */
class BookingJamaah extends RegistrationMember
{
    protected $table = 'registration_members';
}
