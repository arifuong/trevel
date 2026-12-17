<?php

namespace Tests\Feature;

use App\Models\Package;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Tests\TestCase;

class LandingPackageDisplayLimitTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Cache::forget('landing_packages_data');
    }

    private function createActivePackages(int $count): array
    {
        $names = [];

        for ($i = 1; $i <= $count; $i++) {
            $name = sprintf('PAKET LANDING LIMIT %02d', $i);
            $names[] = $name;

            $package = Package::create([
                'name' => $name,
                'slug' => 'paket-landing-limit-' . $i,
                'departure_date' => now()->addMonths(2)->format('Y-m-d'),
                'duration' => 9,
                'status' => 'aktif',
                'price' => 0,
                'facilities' => '-',
                'quota' => 20,
            ]);

            $variant = $package->variants()->create([
                'name' => 'VIP',
                'quota' => 20,
                'status' => 'aktif',
            ]);

            $variant->prices()->create([
                'room_type' => 'quad',
                'normal_price' => 30000000,
                'is_active' => true,
            ]);
        }

        return $names;
    }

    private function packageSection(string $html): string
    {
        $this->assertMatchesRegularExpression('/<section id="paket".*?<\/section>/si', $html);

        preg_match('/<section id="paket".*?<\/section>/si', $html, $matches);

        return $matches[0];
    }

    public function test_three_or_fewer_packages_are_all_shown_without_catalog_button(): void
    {
        $names = $this->createActivePackages(3);

        $response = $this->get(route('home'));

        $response->assertOk();
        $section = $this->packageSection($response->getContent());

        foreach ($names as $name) {
            $this->assertStringContainsString($name, $section);
        }

        $this->assertStringNotContainsString('Lihat semua paket', $section);
        $this->assertStringNotContainsString('hidden lg:flex', $section);
    }

    public function test_four_to_six_packages_show_mobile_limit_and_hide_button_on_desktop(): void
    {
        $names = $this->createActivePackages(5);

        $response = $this->get(route('home'));

        $response->assertOk();
        $section = $this->packageSection($response->getContent());

        foreach ($names as $name) {
            $this->assertStringContainsString($name, $section);
        }

        $this->assertStringContainsString('Lihat semua paket', $section);
        $this->assertStringContainsString('flex justify-center lg:hidden', $section);
        $this->assertSame(2, substr_count($section, 'hidden lg:flex'));
    }

    public function test_more_than_six_packages_render_only_six_on_landing_with_button_for_mobile_and_desktop(): void
    {
        $names = $this->createActivePackages(8);

        $response = $this->get(route('home'));

        $response->assertOk();
        $section = $this->packageSection($response->getContent());

        foreach (array_slice($names, 0, 6) as $name) {
            $this->assertStringContainsString($name, $section);
        }
        $this->assertStringNotContainsString($names[6], $section);
        $this->assertStringNotContainsString($names[7], $section);

        $this->assertStringContainsString('Lihat semua paket', $section);
        $this->assertStringNotContainsString('flex justify-center lg:hidden', $section);
        $this->assertSame(3, substr_count($section, 'hidden lg:flex'));

        $catalog = $this->get(route('paket'));
        $catalog->assertOk();
        foreach ($names as $name) {
            $catalog->assertSee($name);
        }
    }
}
