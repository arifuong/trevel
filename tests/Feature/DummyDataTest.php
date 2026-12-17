<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\DummyDataService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DummyDataTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $jamaah;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create(['role' => 'admin', 'is_active' => true]);
        $this->jamaah = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);
    }

    public function test_only_admin_can_access_dummy_data_tools(): void
    {
        $this->actingAs($this->admin)
            ->get(route('admin.dummy-data.index'))
            ->assertOk()
            ->assertSee('Generate Data Dummy');

        $this->actingAs($this->jamaah)
            ->get(route('admin.dummy-data.index'))
            ->assertRedirect(route('login'));

        $this->actingAs($this->jamaah)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 10])
            ->assertRedirect(route('login'));

        $this->assertSame(0, Package::count());
    }

    public function test_admin_can_generate_dummy_packages_with_full_relations(): void
    {
        $response = $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 10]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $response->assertSessionHas('dummy_result');

        // Halaman tetap ter-render dengan ringkasan hasil aksi terakhir.
        $this->actingAs($this->admin)
            ->get(route('admin.dummy-data.index'))
            ->assertOk()
            ->assertSee('Ringkasan')
            ->assertSee('Generate Dummy Paket');

        $this->assertSame(10, Package::where('is_dummy', true)->count());
        $this->assertGreaterThanOrEqual(10, PackageVariant::where('is_dummy', true)->count());
        $this->assertSame(30, \App\Models\PackageVariantPrice::count());
        $this->assertGreaterThanOrEqual(10, \App\Models\PackageInclude::count());
        $this->assertGreaterThanOrEqual(10, \App\Models\PackageExclude::count());
        $this->assertGreaterThan(0, Hotel::where('is_dummy', true)->count());
        $this->assertGreaterThan(0, \App\Models\Airline::where('is_dummy', true)->count());
        $this->assertSame(0, Package::where('is_dummy', false)->count());

        foreach (Package::with('variants.prices')->get() as $package) {
            $this->assertTrue((bool) $package->is_dummy);
            $this->assertIn($package->status, ['aktif', 'sold_out', 'nonaktif']);
            $this->assertNotEmpty($package->category_label);
            $this->assertGreaterThan(0, (float) $package->price);

            foreach ($package->variants as $variant) {
                $this->assertTrue((bool) $variant->is_dummy);
                $this->assertNotNull($variant->hotel_makkah_id);
                $this->assertNotNull($variant->hotel_madinah_id);
                $this->assertCount(3, $variant->prices);
                $this->assertEqualsCanonicalizing(
                    ['quad', 'triple', 'double'],
                    $variant->prices->pluck('room_type')->all()
                );
                foreach ($variant->prices as $price) {
                    $this->assertGreaterThan(0, (float) $price->normal_price);
                    $this->assertIsInt($price->sort_order);
                }
                $this->assertNotEmpty($variant->airlines);
            }
        }

        // Generate ulang tidak boleh gagal karena bentrok slug unik.
        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 10])
            ->assertSessionHas('success');

        $this->assertSame(20, Package::where('is_dummy', true)->count());
    }

    public function test_admin_can_generate_dummy_jamaah_with_consistent_relations_and_finances(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 10])
            ->assertSessionHas('success');

        $response = $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.jamaah.generate'), ['count' => 25]);

        $response->assertRedirect();
        $response->assertSessionHas('success');
        $response->assertSessionHas('dummy_result');

        $registrations = Registration::where('is_dummy', true)
            ->with(['members.documents', 'payments', 'invoice', 'package'])
            ->get();

        $this->assertCount(25, $registrations);
        $this->assertSame(25, User::where('is_dummy', true)->count());
        $this->assertGreaterThanOrEqual(25, RegistrationMember::where('is_dummy', true)->count());
        $this->assertSame(25, Invoice::where('is_dummy', true)->count());
        $this->assertGreaterThan(25, JamaahDocument::where('is_dummy', true)->count());
        $this->assertGreaterThan(0, Payment::where('is_dummy', true)->count());

        $validStatuses = [
            Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
            Registration::STATUS_JAMAAH,
            Registration::STATUS_CICILAN_PELUNASAN,
            Registration::STATUS_LUNAS,
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
            Registration::STATUS_BERANGKAT,
            Registration::STATUS_SELESAI,
            Registration::STATUS_DIBATALKAN,
        ];

        foreach ($registrations as $registration) {
            $this->assertTrue((bool) $registration->is_dummy);
            $this->assertTrue((bool) $registration->package->is_dummy);
            $this->assertContains($registration->status, $validStatuses);
            $this->assertNotEmpty($registration->members);
            $this->assertNotNull($registration->invoice);
            $this->assertTrue((bool) $registration->invoice->is_dummy);
            $this->assertNotEmpty($registration->user->email);
            $this->assertStringEndsWith('@' . DummyDataService::EMAIL_DOMAIN, $registration->user->email);
            $this->assertTrue((bool) $registration->user->is_dummy);

            $totalPrice = (float) $registration->invoice->total_price;
            $this->assertGreaterThan(0, $totalPrice);

            $approvedSum = (float) $registration->payments
                ->where('status', Payment::STATUS_DISETUJUI)
                ->sum('amount');

            $this->assertLessThanOrEqual($totalPrice + 0.01, $approvedSum, 'Total pembayaran disetujui melebihi harga paket.');
            $this->assertEqualsWithDelta($approvedSum, (float) $registration->invoice->total_paid, 0.01);
            $this->assertEqualsWithDelta(
                max(0, $totalPrice - $approvedSum),
                (float) $registration->invoice->remaining_balance,
                0.01
            );

            foreach ($registration->payments as $payment) {
                $this->assertTrue((bool) $payment->is_dummy);
                $this->assertContains($payment->status, [
                    Payment::STATUS_MENUNGGU_VERIFIKASI,
                    Payment::STATUS_DISETUJUI,
                    Payment::STATUS_DITOLAK,
                ]);
            }

            foreach ($registration->members as $member) {
                $this->assertTrue((bool) $member->is_dummy);
                $this->assertMatchesRegularExpression('/^\d{16}$/', $member->nik);
                $this->assertMatchesRegularExpression('/^\d{16}$/', $member->no_kk);
                $this->assertNotEmpty($member->occupation);
                $this->assertNotEmpty($member->heir_name);
                $this->assertNotEmpty($member->heir_phone);

                foreach ($member->documents as $document) {
                    $this->assertTrue((bool) $document->is_dummy);
                    $this->assertContains($document->status, [
                        JamaahDocument::STATUS_VALID,
                        JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
                        JamaahDocument::STATUS_DITOLAK,
                    ]);
                    Storage::disk('public')->assertExists($document->file_path);
                }
            }
        }

        // Variasi status dari skenario yang dijamin muncul pada 25 data.
        $this->assertGreaterThanOrEqual(6, $registrations->pluck('status')->unique()->count());
        $this->assertGreaterThanOrEqual(2, JamaahDocument::where('is_dummy', true)->distinct()->pluck('status')->count());
        $this->assertSame(3, JamaahDocument::where('is_dummy', true)->distinct()->pluck('status')->count());
        $this->assertGreaterThanOrEqual(2, Payment::where('is_dummy', true)->distinct()->pluck('status')->count());
        $this->assertGreaterThan(0, RegistrationCancellation::whereIn(
            'registration_id',
            $registrations->pluck('id')
        )->count());
    }

    public function test_generate_jamaah_requires_dummy_packages(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.jamaah.generate'), ['count' => 10])
            ->assertRedirect()
            ->assertSessionHas('error');

        $this->assertSame(0, Registration::count());
    }

    public function test_delete_dummy_only_and_preserve_real_data_and_referenced_packages(): void
    {
        // Data asli
        $realPackage = Package::create([
            'name' => 'Paket Asli',
            'price' => 30000000,
            'departure_date' => now()->addMonth()->toDateString(),
            'duration' => 9,
            'quota' => 10,
            'status' => Package::STATUS_AKTIF,
            'package_type' => 'umrah',
            'facilities' => 'Tiket, Hotel',
        ]);
        $realUser = User::factory()->create(['role' => 'jamaah', 'is_active' => true]);
        $realRegistration = Registration::create([
            'user_id' => $realUser->id,
            'package_id' => $realPackage->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'registration_source' => 'website',
        ]);

        // Data dummy
        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 10]);
        $dummyPackage = Package::where('is_dummy', true)->first();

        // Pendaftaran ASLI (non-dummy) yang mereferensikan paket dummy: paket tidak boleh dihapus.
        $linkedRealRegistration = Registration::create([
            'user_id' => $realUser->id,
            'package_id' => $dummyPackage->id,
            'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            'registration_source' => 'website',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.jamaah.generate'), ['count' => 10])
            ->assertSessionHas('success');

        $this->assertSame(10, Registration::where('is_dummy', true)->count());

        // Hapus dummy jamaah: data asli tetap ada.
        $this->actingAs($this->admin)
            ->delete(route('admin.dummy-data.jamaah.destroy'))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(0, Registration::where('is_dummy', true)->count());
        $this->assertSame(0, RegistrationMember::where('is_dummy', true)->count());
        $this->assertSame(0, Payment::where('is_dummy', true)->count());
        $this->assertSame(0, Invoice::where('is_dummy', true)->count());
        $this->assertSame(0, JamaahDocument::where('is_dummy', true)->count());
        $this->assertSame(0, User::where('is_dummy', true)->count());
        $this->assertDatabaseHas('packages', ['id' => $realPackage->id]);
        $this->assertDatabaseHas('registrations', ['id' => $realRegistration->id]);
        $this->assertDatabaseHas('registrations', ['id' => $linkedRealRegistration->id]);

        // Hapus dummy paket: paket yang direferensikan pendaftaran asli dilewati.
        $response = $this->actingAs($this->admin)
            ->delete(route('admin.dummy-data.packages.destroy'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('packages', ['id' => $realPackage->id]);
        $this->assertDatabaseHas('packages', ['id' => $dummyPackage->id]);
        $this->assertSame(1, Package::where('is_dummy', true)->count());
    }

    public function test_delete_all_dummy_removes_dummy_everything_and_keeps_real(): void
    {
        $realPackage = Package::create([
            'name' => 'Paket Real Keep',
            'price' => 30000000,
            'departure_date' => now()->addMonth()->toDateString(),
            'duration' => 9,
            'quota' => 10,
            'status' => Package::STATUS_AKTIF,
            'package_type' => 'umrah',
            'facilities' => 'Tiket, Hotel',
        ]);

        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 10]);
        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.jamaah.generate'), ['count' => 10]);

        $this->assertGreaterThan(0, Registration::where('is_dummy', true)->count());

        $this->actingAs($this->admin)
            ->delete(route('admin.dummy-data.all.destroy'))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertSame(0, Package::where('is_dummy', true)->count());
        $this->assertSame(0, Registration::where('is_dummy', true)->count());
        $this->assertSame(0, RegistrationMember::where('is_dummy', true)->count());
        $this->assertSame(0, PackageVariant::where('is_dummy', true)->count());
        $this->assertSame(0, Hotel::where('is_dummy', true)->count());
        $this->assertDatabaseHas('packages', ['id' => $realPackage->id]);
        $this->assertSame(1, Package::count());
    }

    public function test_invalid_count_is_rejected(): void
    {
        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.packages.generate'), ['count' => 999])
            ->assertSessionHasErrors('count');

        $this->actingAs($this->admin)
            ->post(route('admin.dummy-data.jamaah.generate'), ['count' => 7])
            ->assertSessionHasErrors('count');

        $this->assertSame(0, Package::count());
    }

    private function assertIn($value, array $allowed): void
    {
        $this->assertContains($value, $allowed);
    }
}
