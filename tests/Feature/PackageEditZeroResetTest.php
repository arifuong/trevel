<?php

namespace Tests\Feature;

use App\Models\Airline;
use App\Models\Hotel;
use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PackageEditZeroResetTest extends TestCase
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
            'name' => 'Umroh Awal Tahun',
            'slug' => 'umroh-awal-tahun',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 9,
            'status' => 'aktif',
            'price' => 0,
            'facilities' => '-',
            'quota' => 30,
        ]);
    }

    public function test_1_edit_text_and_upload_new_photos_preserves_all_data_together(): void
    {
        $package = $this->makePackage();

        $makkahHotel = Hotel::create([
            'name' => 'Hotel Makkah Lama',
            'city' => 'makkah',
            'star_rating' => 'Bintang 4',
            'status' => 'aktif',
        ]);
        $madinahHotel = Hotel::create([
            'name' => 'Hotel Madinah Lama',
            'city' => 'madinah',
            'star_rating' => 'Bintang 4',
            'status' => 'aktif',
        ]);
        $newMakkahHotel = Hotel::create([
            'name' => 'Pullman Zamzam Makkah Baru',
            'city' => 'makkah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
        ]);
        $airline = Airline::create([
            'name' => 'Garuda Indonesia',
            'code' => 'GA',
            'status' => 'aktif',
        ]);

        $oldMainPhoto = UploadedFile::fake()->image('old_variant.jpg')->store('packages/variants/photos', 'public');

        $variant = $package->variants()->create([
            'name' => 'VIP Awal',
            'description' => 'Deskripsi lama',
            'quota' => 15,
            'status' => 'aktif',
            'sort_order' => 1,
            'hotel_makkah_id' => $makkahHotel->id,
            'hotel_madinah_id' => $madinahHotel->id,
            'main_photo' => $oldMainPhoto,
        ]);

        $variant->prices()->create([
            'room_type' => 'quad',
            'normal_price' => 30000000,
            'is_active' => true,
        ]);

        // Admin mengedit SEMUA field teks, mengganti foto utama, dan memperbarui relasi.
        $response = $this->actingAs($this->admin)->put(route('admin.packages.variants.update', [$package, $variant]), [
            'name' => 'VIP Ramadhan 2027',
            'description' => 'Paket umroh nyaman, premium, dan lengkap',
            'quota' => 25,
            'status' => 'aktif',
            'sort_order' => 2,
            'hotel_makkah_id' => $newMakkahHotel->id,
            'hotel_madinah_id' => $madinahHotel->id,
            'airline_ids' => [$airline->id],
            'prices' => [
                [
                    'room_type' => 'quad',
                    'normal_price' => 35000000,
                    'promo_price' => 33000000,
                    'has_promo' => '1',
                    'is_active' => '1',
                ],
            ],
            'main_photo' => UploadedFile::fake()->image('variant_new.jpg', 800, 600),
            'has_include_override' => '1',
            'override_includes' => ['Tiket Pesawat PP', 'Visa Umroh'],
            'has_exclude_override' => '1',
            'override_excludes' => ['Paspor'],
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $variant->refresh();

        // Verifikasi semua teks yang diedit tersimpan
        $this->assertEquals('VIP Ramadhan 2027', $variant->name);
        $this->assertEquals('Paket umroh nyaman, premium, dan lengkap', $variant->description);
        $this->assertEquals(25, $variant->quota);
        $this->assertEquals($newMakkahHotel->id, $variant->hotel_makkah_id);
        $this->assertEquals($madinahHotel->id, $variant->hotel_madinah_id);
        $this->assertSame('Pullman Zamzam Makkah Baru', $variant->hotel_makkah_name);

        // Verifikasi harga terupdate
        $price = $variant->prices()->where('room_type', 'quad')->first();
        $this->assertEquals(35000000, (float) $price->normal_price);
        $this->assertEquals(33000000, (float) $price->promo_price);

        // Verifikasi relasi airlines & override include/exclude
        $this->assertEquals([$airline->id], $variant->airlines()->pluck('airlines.id')->all());
        $this->assertCount(2, $variant->overrideIncludes);
        $this->assertCount(1, $variant->overrideExcludes);

        // Foto utama lama diganti, file lama dibersihkan.
        Storage::disk('public')->assertMissing($oldMainPhoto);
        Storage::disk('public')->assertExists($variant->main_photo);
        $this->assertNotEquals($oldMainPhoto, $variant->main_photo);
    }

    public function test_2_editing_variant_text_only_preserves_existing_main_photo(): void
    {
        $package = $this->makePackage();

        $variantPhoto = UploadedFile::fake()->image('bisnis.jpg')->store('packages/variants/photos', 'public');
        $variant = $package->variants()->create([
            'name' => 'Bisnis',
            'description' => 'Deskripsi Asli Bisnis',
            'quota' => 20,
            'status' => 'aktif',
            'main_photo' => $variantPhoto,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.packages.variants.update', [$package, $variant]), [
            'name' => 'Bisnis Plus',
            'description' => 'Deskripsi Baru Bisnis',
            'quota' => 22,
            'status' => 'aktif',
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $variant->refresh();
        $this->assertEquals('Bisnis Plus', $variant->name);
        $this->assertEquals('Deskripsi Baru Bisnis', $variant->description);
        $this->assertEquals(22, $variant->quota);
        $this->assertEquals($variantPhoto, $variant->main_photo);
        Storage::disk('public')->assertExists($variantPhoto);
    }

    public function test_3_upload_package_photo_independently_does_not_reset_package_fields(): void
    {
        $package = Package::create([
            'name' => 'Paket Bintang 5',
            'departure_date' => '2027-05-10',
            'duration' => 14,
            'status' => 'aktif',
            'description' => 'Deskripsi paket bintang 5 asli',
            'price' => 45000000,
            'facilities' => '-',
            'quota' => 20,
        ]);

        // Upload main photo saja
        $response = $this->actingAs($this->admin)->postJson(route('admin.packages.upload-photo', $package), [
            'main_photo' => UploadedFile::fake()->image('package_hero.jpg', 1200, 800),
        ]);

        $response->assertOk();
        $response->assertJson(['success' => true]);

        $package->refresh();
        $this->assertNotNull($package->main_photo);
        $this->assertEquals('Paket Bintang 5', $package->name);
        $this->assertEquals('2027-05-10', $package->departure_date->format('Y-m-d'));
        $this->assertEquals(14, $package->duration);
        $this->assertEquals('Deskripsi paket bintang 5 asli', $package->description);
    }

    public function test_4_updating_package_replaces_main_photo_and_preserves_other_fields(): void
    {
        $oldPackagePhoto = UploadedFile::fake()->image('old_package.jpg')->store('packages/photos', 'public');
        $package = Package::create([
            'name' => 'Umroh Syawal',
            'slug' => 'umroh-syawal',
            'departure_date' => now()->addMonths(2)->format('Y-m-d'),
            'duration' => 9,
            'status' => 'aktif',
            'description' => 'Deskripsi lama',
            'price' => 0,
            'facilities' => '-',
            'quota' => 30,
            'main_photo' => $oldPackagePhoto,
        ]);

        $response = $this->actingAs($this->admin)->put(route('admin.packages.update', $package), [
            'name' => 'Umroh Syawal Premium',
            'departure_date' => now()->addMonths(3)->format('Y-m-d'),
            'duration' => 10,
            'status' => 'aktif',
            'package_type' => 'umrah',
            'description' => 'Deskripsi baru',
            'main_photo' => UploadedFile::fake()->image('new_package.jpg', 1200, 800),
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $package->refresh();
        $this->assertEquals('Umroh Syawal Premium', $package->name);
        $this->assertEquals(10, $package->duration);
        $this->assertEquals('Deskripsi baru', $package->description);
        $this->assertNotEquals($oldPackagePhoto, $package->main_photo);
        Storage::disk('public')->assertMissing($oldPackagePhoto);
        Storage::disk('public')->assertExists($package->main_photo);
    }

    public function test_5_editing_text_only_does_not_reset_master_hotel_photos(): void
    {
        $package = $this->makePackage();

        $hotel = Hotel::create([
            'name' => 'Hotel Master Liburan',
            'city' => 'makkah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
        ]);
        $galleryPath = UploadedFile::fake()->image('hotel_photo.jpg')->store('hotels/photos', 'public');
        $photo = $hotel->photos()->create([
            'photo_path' => $galleryPath,
            'category' => 'gallery',
            'sort_order' => 1,
        ]);

        $variant = $package->variants()->create([
            'name' => 'VIP',
            'quota' => 10,
            'status' => 'aktif',
            'hotel_makkah_id' => $hotel->id,
        ]);

        // Edit teks saja tanpa upload atau hapus foto.
        $response = $this->actingAs($this->admin)->put(route('admin.packages.variants.update', [$package, $variant]), [
            'name' => 'VIP Exclusive Gold',
            'quota' => 12,
            'status' => 'aktif',
            'hotel_makkah_id' => $hotel->id,
        ]);

        $response->assertRedirect(route('admin.packages.show', $package));

        $variant->refresh();
        $this->assertEquals('VIP Exclusive Gold', $variant->name);
        $this->assertEquals($hotel->id, $variant->hotel_makkah_id);

        // Foto hotel master harus tetap utuh
        $this->assertDatabaseHas('hotel_photos', ['id' => $photo->id]);
        Storage::disk('public')->assertExists($galleryPath);
    }
}
