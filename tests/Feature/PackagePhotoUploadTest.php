<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PackagePhotoUploadTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $this->admin = User::factory()->create([
            'role' => 'admin',
        ]);
    }

    private function makePackage(): Package
    {
        return Package::create([
            'name' => 'PAKET UMROH SPESIAL 12 HARI',
            'slug' => 'paket-umroh-spesial-12-hari',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 12,
            'status' => 'aktif',
            'price' => 0,
            'facilities' => '-',
            'quota' => 0,
        ]);
    }

    public function test_1_admin_can_create_parent_package_with_main_photo(): void
    {
        $mainPhoto = UploadedFile::fake()->image('parent_main.jpg', 800, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.packages.store'), [
            'name' => 'PAKET UMROH SPESIAL 12 HARI',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 12,
            'description' => 'Paket umroh 12 hari.',
            'status' => 'aktif',
            'package_type' => 'umrah',
            'main_photo' => $mainPhoto,
        ]);

        $response->assertRedirect();

        $package = Package::where('name', 'PAKET UMROH SPESIAL 12 HARI')->first();
        $this->assertNotNull($package);
        $this->assertNotNull($package->main_photo);

        // Verify storage files exist
        Storage::disk('public')->assertExists($package->main_photo);
    }

    public function test_admin_cannot_upload_pdf_for_packages(): void
    {
        $pdfFile = UploadedFile::fake()->create('document.pdf', 1024, 'application/pdf');

        $response = $this->actingAs($this->admin)->post(route('admin.packages.store'), [
            'name' => 'PAKET UMROH SPESIAL',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 12,
            'status' => 'aktif',
            'package_type' => 'umrah',
            'main_photo' => $pdfFile,
        ]);

        $response->assertSessionHasErrors('main_photo');
    }

    public function test_2_and_3_admin_can_create_variant_with_main_photo_and_airlines(): void
    {
        $package = $this->makePackage();

        $airlineDeparture = Airline::create([
            'name' => 'Saudia Airlines',
            'code' => 'SV',
            'status' => 'aktif',
        ]);
        $airlineReturn = Airline::create([
            'name' => 'Garuda Indonesia',
            'code' => 'GA',
            'status' => 'aktif',
        ]);

        $variantPhoto = UploadedFile::fake()->image('vip_main.jpg', 800, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.packages.variants.store', $package), [
            'name' => 'VIP',
            'description' => 'Kelas VIP Bintang 5',
            'quota' => 15,
            'status' => 'aktif',
            'main_photo' => $variantPhoto,
            'airline_ids' => [$airlineDeparture->id, $airlineReturn->id],
            'prices' => [
                ['room_type' => 'quad', 'normal_price' => 42000000, 'promo_price' => 40000000, 'has_promo' => '1', 'is_active' => '1'],
            ],
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $variant = PackageVariant::where('package_id', $package->id)->where('name', 'VIP')->firstOrFail();

        // Verify storage file
        Storage::disk('public')->assertExists($variant->main_photo);

        // Verify airline relations (many-to-many)
        $this->assertEqualsCanonicalizing(
            [$airlineDeparture->id, $airlineReturn->id],
            $variant->airlines()->pluck('airlines.id')->all()
        );
    }

    public function test_4_and_5_admin_can_assign_master_hotels_and_hotel_photos_are_reused(): void
    {
        $package = $this->makePackage();

        $makkahHotel = Hotel::create([
            'name' => 'Dar Al Eiman Royal',
            'city' => 'makkah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
        ]);
        $madinahHotel = Hotel::create([
            'name' => 'Millennium Al Aqiq',
            'city' => 'madinah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
        ]);

        // Foto hotel dikelola di master hotel, bukan lagi di sub-paket.
        $hotelResponse = $this->actingAs($this->admin)->put(route('admin.hotels.update', $makkahHotel), [
            'name' => 'Dar Al Eiman Royal',
            'city' => 'makkah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
            'gallery_photos' => [
                UploadedFile::fake()->image('makkah_main.jpg'),
                UploadedFile::fake()->image('makkah_room.jpg'),
            ],
        ]);
        $hotelResponse->assertRedirect(route('admin.hotels.index'));

        $makkahHotel->refresh();
        $this->assertCount(2, $makkahHotel->photos);

        foreach ($makkahHotel->photos as $photo) {
            Storage::disk('public')->assertExists($photo->photo_path);
            $this->assertEquals('gallery', $photo->category);
        }

        // Sub-paket cukup menautkan hotel master.
        $response = $this->actingAs($this->admin)->post(route('admin.packages.variants.store', $package), [
            'name' => 'VIP',
            'quota' => 15,
            'status' => 'aktif',
            'hotel_makkah_id' => $makkahHotel->id,
            'hotel_madinah_id' => $madinahHotel->id,
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $variant = PackageVariant::where('package_id', $package->id)->where('name', 'VIP')->firstOrFail();
        $this->assertEquals($makkahHotel->id, $variant->hotel_makkah_id);
        $this->assertEquals($madinahHotel->id, $variant->hotel_madinah_id);
        $this->assertCount(2, $variant->hotelMakkah->photos);
    }

    public function test_6_editing_variant_replaces_main_photo_and_deletes_old_file(): void
    {
        $package = $this->makePackage();

        $oldPhoto = UploadedFile::fake()->image('old_main.jpg')->store('packages/variants/photos', 'public');

        $variant = $package->variants()->create([
            'name' => 'VIP',
            'slug' => 'vip-12h',
            'quota' => 10,
            'status' => 'aktif',
            'main_photo' => $oldPhoto,
        ]);

        Storage::disk('public')->assertExists($oldPhoto);

        $newPhoto = UploadedFile::fake()->image('new_main.jpg');

        $response = $this->actingAs($this->admin)->put(route('admin.packages.variants.update', [$package, $variant]), [
            'name' => 'VIP',
            'quota' => 10,
            'status' => 'aktif',
            'main_photo' => $newPhoto,
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $variant->refresh();

        // Old file must be removed from storage
        Storage::disk('public')->assertMissing($oldPhoto);
        // New file must exist
        Storage::disk('public')->assertExists($variant->main_photo);
        $this->assertNotEquals($oldPhoto, $variant->main_photo);
    }

    public function test_7_deleting_variant_removes_its_main_photo_and_keeps_master_hotel(): void
    {
        $package = $this->makePackage();

        $hotel = Hotel::create([
            'name' => 'Hotel Tetap Ada',
            'city' => 'makkah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
        ]);

        $variantPhoto = UploadedFile::fake()->image('variant.jpg')->store('packages/variants/photos', 'public');
        $variant = $package->variants()->create([
            'name' => 'VIP',
            'slug' => 'vip-hotel',
            'quota' => 10,
            'status' => 'aktif',
            'main_photo' => $variantPhoto,
            'hotel_makkah_id' => $hotel->id,
        ]);

        Storage::disk('public')->assertExists($variantPhoto);

        $response = $this->actingAs($this->admin)->delete(route('admin.packages.variants.destroy', [$package, $variant]));

        $response->assertRedirect(route('admin.packages.show', $package));
        Storage::disk('public')->assertMissing($variantPhoto);
        $this->assertDatabaseMissing('package_variants', ['id' => $variant->id]);
        $this->assertDatabaseHas('hotels', ['id' => $hotel->id]);
    }
}
