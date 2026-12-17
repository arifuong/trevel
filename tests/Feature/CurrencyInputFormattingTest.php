<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Registration;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CurrencyInputFormattingTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $agen;
    protected User $jamaah;
    protected Package $package;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::factory()->agen()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $this->agen = User::factory()->agen()->create([
            'role' => 'agen',
            'is_active' => true,
        ]);

        $this->jamaah = User::factory()->agen()->create([
            'role' => 'jamaah',
            'is_active' => true,
        ]);

        $this->package = Package::create([
            'name' => 'Paket Umrah Mabrur 12 Hari',
            'package_type' => 'umrah',
            'duration' => 12,
            'facilities' => 'Hotel, Makan, Transport',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'quota' => 45,
            'price' => 0,
            'status' => 'aktif',
        ]);

        $mockWhatsapp = $this->createMock(\App\Contracts\WhatsAppNotificationInterface::class);
        $mockWhatsapp->method('sendMessage')->willReturn(true);
        $this->app->instance(\App\Contracts\WhatsAppNotificationInterface::class, $mockWhatsapp);
    }

    public function test_currency_input_component_renders_formatted_display_and_raw_hidden_value(): void
    {
        $rendered = Blade::render(
            '<x-currency-input name="amount" value="45000000" label="Nominal Uang" />'
        );

        // Display input should have value formatted with dots
        $this->assertStringContainsString('value="45.000.000"', $rendered);
        $this->assertStringContainsString('x-currency', $rendered);
        $this->assertStringContainsString('Rp', $rendered);

        // Hidden input should have name="amount" and raw unformatted value 45000000
        $this->assertStringContainsString('name="amount"', $rendered);
        $this->assertStringContainsString('value="45000000"', $rendered);
        $this->assertStringContainsString('class="x-currency-raw"', $rendered);
    }

    public function test_currency_input_handles_empty_or_zero_values(): void
    {
        $renderedEmpty = Blade::render(
            '<x-currency-input name="price" value="" />'
        );
        $this->assertStringContainsString('value=""', $renderedEmpty);

        $renderedZero = Blade::render(
            '<x-currency-input name="price" value="0" />'
        );
        $this->assertStringContainsString('value="0"', $renderedZero);
    }

    public function test_currency_input_component_renders_with_model_binding(): void
    {
        $rendered = Blade::render(
            '<x-currency-input name="amount" model="amount" />'
        );

        $this->assertStringContainsString('x-currency=amount', $rendered);
        $this->assertStringContainsString(':value=amount', $rendered);
    }

    public function test_admin_payment_modal_submits_raw_amount_successfully(): void
    {
        Storage::fake('public');

        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'registration_number' => 'REG-ADMIN-001',
            'status' => 'menunggu_pembayaran_dp',
            'booking_date' => now(),
            'notes' => 'Test Registration',
        ]);

        $registration->invoice()->create([
            'total_price' => 35000000,
            'total_paid' => 0,
            'remaining_balance' => 35000000,
            'due_date' => now()->addDays(7),
            'status' => 'belum_lunas',
        ]);

        $file = UploadedFile::fake()->image('struk.jpg', 600, 400);

        // Form submission transmits raw integer from hidden input
        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $registration),
            [
                'type' => 'dp',
                'payment_method' => 'transfer',
                'amount' => '5000000',
                'proof_file' => $file,
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'amount' => 5000000,
            'status' => \App\Models\Payment::STATUS_DISETUJUI,
        ]);
    }

    public function test_agen_payment_submits_raw_amount_successfully(): void
    {
        Storage::fake('public');

        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'created_by' => $this->agen->id,
            'agent_id' => $this->agen->id,
            'package_id' => $this->package->id,
            'registration_number' => 'REG-AGEN-001',
            'status' => 'menunggu_pembayaran_dp',
            'booking_date' => now(),
            'notes' => 'Test Booking Agen',
        ]);

        $registration->invoice()->create([
            'total_price' => 35000000,
            'total_paid' => 0,
            'remaining_balance' => 35000000,
            'due_date' => now()->addDays(7),
            'status' => 'belum_lunas',
        ]);

        $file = UploadedFile::fake()->image('bukti_transfer.jpg', 600, 400);

        $response = $this->actingAs($this->agen)->post(
            route('agen.bookings.payment.store', $registration),
            [
                'type' => 'dp',
                'payment_method' => 'transfer',
                'amount' => '5000000',
                'proof_file' => $file,
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'amount' => 5000000,
            'status' => \App\Models\Payment::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    public function test_jamaah_pelunasan_payment_submits_raw_amount_successfully(): void
    {
        Storage::fake('public');

        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'registration_number' => 'REG-JAMAAH-001',
            'status' => 'menunggu_pelunasan',
            'booking_date' => now(),
        ]);

        $registration->invoice()->create([
            'total_price' => 35000000,
            'total_paid' => 5000000,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
            'status' => 'belum_lunas',
        ]);

        $file = UploadedFile::fake()->image('pelunasan.jpg', 600, 400);

        $response = $this->actingAs($this->jamaah)->post(
            route('jamaah.payment.pelunasan.store'),
            [
                'amount' => '10000000',
                'proof_file' => $file,
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'amount' => 10000000,
            'type' => 'pelunasan',
            'status' => \App\Models\Payment::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    public function test_jamaah_dp_payment_submits_raw_amount_successfully(): void
    {
        Storage::fake('public');

        $registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'package_id' => $this->package->id,
            'registration_number' => 'REG-JAMAAH-DP-01',
            'status' => 'menunggu_pembayaran_dp',
            'booking_date' => now(),
        ]);

        $registration->invoice()->create([
            'total_price' => 35000000,
            'total_paid' => 0,
            'remaining_balance' => 35000000,
            'due_date' => now()->addDays(7),
            'status' => 'belum_lunas',
        ]);

        $file = UploadedFile::fake()->image('dp.jpg', 600, 400);

        $response = $this->actingAs($this->jamaah)->post(
            route('jamaah.payment.dp.store'),
            [
                'amount' => '5000000',
                'proof_file' => $file,
            ]
        );

        $response->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'amount' => 5000000,
            'type' => 'dp',
            'status' => \App\Models\Payment::STATUS_MENUNGGU_VERIFIKASI,
        ]);
    }

    public function test_package_variant_creates_with_raw_prices_matrix(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.packages.variants.store', $this->package),
            [
                'name' => 'Sub-Paket Gold',
                'quota' => 25,
                'status' => 'aktif',
                'prices' => [
                    [
                        'room_type' => 'quad',
                        'normal_price' => '32000000',
                        'has_promo' => '1',
                        'promo_price' => '30000000',
                        'is_active' => '1',
                    ],
                    [
                        'room_type' => 'triple',
                        'normal_price' => '34000000',
                        'has_promo' => '0',
                        'promo_price' => '',
                        'is_active' => '1',
                    ],
                    [
                        'room_type' => 'double',
                        'normal_price' => '36000000',
                        'has_promo' => '0',
                        'promo_price' => '',
                        'is_active' => '1',
                    ],
                ],
            ]
        );

        $response->assertRedirect(route('admin.packages.show', $this->package));

        $variant = PackageVariant::where('name', 'Sub-Paket Gold')->first();
        $this->assertNotNull($variant);

        $this->assertDatabaseHas('package_variant_prices', [
            'package_variant_id' => $variant->id,
            'room_type' => 'quad',
            'normal_price' => 32000000,
            'promo_price' => 30000000,
            'is_active' => true,
        ]);

        $this->assertDatabaseHas('package_variant_prices', [
            'package_variant_id' => $variant->id,
            'room_type' => 'triple',
            'normal_price' => 34000000,
            'is_active' => true,
        ]);
    }
}
