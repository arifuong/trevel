<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PackageDepartureCalendarTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('landing_packages_data');
    }

    private function makePackage(array $overrides = []): Package
    {
        return Package::create(array_merge([
            'name' => 'Paket Kalender Uji',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 9,
            'status' => 'aktif',
            'price' => 20000000,
            'facilities' => '-',
            'quota' => 20,
        ], $overrides));
    }

    private function consumeSeats(Package $package, int $count): void
    {
        $user = User::factory()->create(['role' => 'jamaah']);
        $registration = Registration::create([
            'user_id' => $user->id,
            'package_id' => $package->id,
            'room_type' => 'quad',
            'status' => Registration::STATUS_JAMAAH,
        ]);

        for ($i = 1; $i <= $count; $i++) {
            $registration->members()->create([
                'name' => 'Jamaah Kalender ' . $i,
                'nik' => '327301010190' . str_pad((string) $i, 4, '0', STR_PAD_LEFT),
                'no_kk' => '3273010101900000',
                'relationship' => 'diri_sendiri',
            ]);
        }
    }

    public function test_calendar_button_opens_departure_list_and_keeps_whatsapp_separate(): void
    {
        $package = $this->makePackage(['name' => 'Paket Kalender Aktif']);

        $response = $this->get(route('paket.detail', $package->slug));

        $response->assertOk();
        $response->assertSee('Lihat Kalender');
        $response->assertSee('Kalender Keberangkatan');
        $response->assertSee('Tanya via WhatsApp');
        $response->assertSee('departures:');
        $response->assertSee('Tersedia');
        $response->assertSee('Paket Kalender Aktif');
    }

    public function test_calendar_shows_package_dates_range_and_derived_return_date(): void
    {
        $package = $this->makePackage([
            'name' => 'Paket Rentang Tanggal',
            'departure_date' => '2027-01-10',
            'duration' => 9,
            'quota' => 30,
        ]);

        $response = $this->get(route('paket.detail', $package->slug));

        $response->assertOk();
        // 9 hari inklusif: 10 Januari -> 18 Januari 2027.
        $departure = \Carbon\Carbon::parse('2027-01-10');
        $returnDate = $departure->copy()->addDays(8);
        $response->assertSee('2027-01-10');
        $response->assertSee($departure->translatedFormat('d F Y'));
        $response->assertSee($returnDate->translatedFormat('d F Y'));
    }

    public function test_inactive_package_is_hidden_from_public_calendar(): void
    {
        $active = $this->makePackage(['name' => 'Paket Publik Aktif']);
        $inactive = $this->makePackage(['name' => 'Paket Publik Nonaktif', 'status' => 'nonaktif']);

        $response = $this->get(route('paket.detail', $active->slug));

        $response->assertOk();
        $response->assertSee('Paket Publik Aktif');
        $response->assertDontSee('Paket Publik Nonaktif');
    }

    public function test_full_package_is_marked_as_full_and_near_full_package_as_almost_full(): void
    {
        $full = $this->makePackage(['name' => 'Paket Kalender Penuh', 'quota' => 1]);
        $this->consumeSeats($full, 1);

        $almost = $this->makePackage(['name' => 'Paket Kalender Hampir Penuh', 'quota' => 4]);
        $this->consumeSeats($almost, 2);

        $response = $this->get(route('paket.detail', $full->slug));

        $response->assertOk();
        $response->assertSee('Penuh');
        $response->assertSee('Hampir Penuh');
        $response->assertSee('Kursi habis');
        $response->assertSee('Paket Kalender Hampir Penuh');
    }

    public function test_calendar_does_not_introduce_n_plus_one_queries(): void
    {
        $package = $this->makePackage(['name' => 'Paket Query Kalender']);

        // Permintaan pertama menghangatkan cache data paket landing.
        $this->get(route('paket.detail', $package->slug))->assertOk();

        DB::enableQueryLog();
        $this->get(route('paket.detail', $package->slug))->assertOk();
        $queryCount = count(DB::getQueryLog());
        DB::disableQueryLog();

        // Baseline halaman detail ±4 query saat cache hangat; kalender tidak menambah query per paket.
        $this->assertLessThanOrEqual(8, $queryCount, 'Jumlah query halaman detail membengkak: ' . $queryCount);
    }
}
