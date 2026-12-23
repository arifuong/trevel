<x-layouts.jamaah title="Pendaftaran Paket - PT. Zein Internasional">
    @include('shared.registration-form', [
        'registrationMode' => 'jamaah',
        'backRoute' => route('jamaah.dashboard'),
        'backLabel' => 'Beranda',
        'storeRoute' => route('jamaah.registration.store'),
        'detailRouteName' => 'jamaah.registration.package-detail',
    ])
</x-layouts.jamaah>
