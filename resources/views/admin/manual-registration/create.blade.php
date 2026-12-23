<x-layouts.admin title="Daftarkan Jamaah Baru">
    @php
        $registrationMode = auth()->user()->isAgen() ? 'agen' : 'admin';
    @endphp

    @include('shared.registration-form', [
        'registrationMode' => $registrationMode,
        'backRoute' => $registrationMode === 'agen' ? route('agen.bookings.index') : route('admin.registrations.index'),
        'backLabel' => $registrationMode === 'agen' ? 'Booking Saya' : 'Pendaftaran',
        'storeRoute' => route($manualRegistrationStoreRoute),
        'detailRouteName' => $registrationMode === 'agen' ? 'agen.manual-registration.package-detail' : 'admin.manual-registration.package-detail',
    ])
</x-layouts.admin>
