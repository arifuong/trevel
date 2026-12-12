<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

/**
 * Regression test for the Alpine x-text SyntaxError in the master-data delete
 * confirmation dialogs. The expressions used to embed a raw double quote with
 * \" inside a double-quoted HTML attribute, so the browser parsed only "'\" and
 * Alpine threw "SyntaxError: Unexpected token '\'".
 *
 * The fix uses &quot; entities, which the HTML parser decodes back to a valid
 * JavaScript expression before Alpine evaluates it.
 */
class AdminDeleteDialogXTextTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);
    }

    private function assertPageHasValidQuoteExpression(string $url, string $variable): void
    {
        $response = $this->actingAs($this->admin)->get($url);
        $response->assertOk();

        $html = $response->getContent();
        $dom = new \DOMDocument();
        libxml_use_internal_errors(true);
        $dom->loadHTML('<?xml encoding="UTF-8">' . $html);
        libxml_clear_errors();

        $xpath = new \DOMXPath($dom);
        $expressions = [];
        foreach ($xpath->query('//*[@x-text]') as $node) {
            $expressions[] = $node->getAttribute('x-text');
        }

        $expected = "'\"' + {$variable} + '\"'";
        $this->assertContains(
            $expected,
            $expressions,
            "Expected a valid x-text expression for {$variable} on {$url}. Found: " . json_encode($expressions)
        );
    }

    public function test_hotel_index_delete_dialog_x_text_is_valid(): void
    {
        Hotel::create([
            'name' => 'Hotel Dialog Uji',
            'city' => Hotel::CITY_MAKKAH,
            'star_rating' => 5,
            'status' => Hotel::STATUS_AKTIF,
        ]);

        $this->assertPageHasValidQuoteExpression(route('admin.hotels.index'), 'itemNameToDelete');
    }

    public function test_airline_index_delete_dialog_x_text_is_valid(): void
    {
        Airline::create([
            'name' => 'Maskapai Dialog Uji',
            'status' => Airline::STATUS_AKTIF,
        ]);

        $this->assertPageHasValidQuoteExpression(route('admin.airlines.index'), 'itemNameToDelete');
    }

    public function test_package_index_delete_dialog_x_text_is_valid(): void
    {
        Package::create([
            'name' => 'Paket Dialog Uji',
            'slug' => 'paket-dialog-uji-' . Str::random(6),
            'price' => 30000000,
            'duration' => 10,
            'departure_date' => now()->addMonths(3)->format('Y-m-d'),
            'quota' => 20,
            'status' => 'aktif',
            'facilities' => '-',
        ]);

        $this->assertPageHasValidQuoteExpression(route('admin.packages.index'), 'itemNameToDelete');
    }

    public function test_package_detail_delete_dialog_x_text_is_valid(): void
    {
        $package = Package::create([
            'name' => 'Paket Detail Dialog Uji',
            'slug' => 'paket-detail-dialog-uji-' . Str::random(6),
            'price' => 30000000,
            'duration' => 10,
            'departure_date' => now()->addMonths(3)->format('Y-m-d'),
            'quota' => 20,
            'status' => 'aktif',
            'facilities' => '-',
        ]);

        $package->variants()->create([
            'name' => 'VIP',
            'quota' => 10,
            'status' => 'aktif',
        ]);

        $this->assertPageHasValidQuoteExpression(
            route('admin.packages.show', $package),
            'variantNameToDelete'
        );
    }
}
