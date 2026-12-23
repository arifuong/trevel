<?php

namespace Tests\Feature;

use App\Models\Hotel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HotelPhotoPersistenceTest extends TestCase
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

    private function payload(array $overrides = []): array
    {
        return array_merge([
            'name' => 'Pullman Zamzam Makkah',
            'city' => 'makkah',
            'star_rating' => 'Bintang 5',
            'status' => 'aktif',
            'description' => 'Hotel dekat Masjidil Haram.',
        ], $overrides);
    }

    private function hotelWithPhotos(): array
    {
        $mainPhoto = UploadedFile::fake()->image('hotel_main.jpg', 800, 600);
        $galleryA = UploadedFile::fake()->image('hotel_a.jpg', 800, 600);
        $galleryB = UploadedFile::fake()->image('hotel_b.jpg', 800, 600);

        $response = $this->actingAs($this->admin)->post(route('admin.hotels.store'), $this->payload([
            'main_photo' => $mainPhoto,
            'gallery_photos' => [$galleryA, $galleryB],
        ]));

        $response->assertRedirect(route('admin.hotels.index'));

        $hotel = Hotel::latest('id')->firstOrFail();
        $hotel->load('photos');

        return [$hotel, $hotel->main_photo, $hotel->photos->pluck('id')->all()];
    }

    public function test_1_creating_hotel_with_main_and_gallery_photos_persists_all_files(): void
    {
        [$hotel, $mainPhoto, $galleryIds] = $this->hotelWithPhotos();

        $this->assertNotNull($mainPhoto);
        Storage::disk('public')->assertExists($mainPhoto);
        Storage::disk('public')->assertExists($hotel->main_photo);

        $this->assertCount(2, $galleryIds);
        foreach ($hotel->photos as $photo) {
            Storage::disk('public')->assertExists($photo->photo_path);
            $this->assertEquals('gallery', $photo->category);
        }
    }

    public function test_2_editing_hotel_data_without_uploading_photos_preserves_all_photos(): void
    {
        [$hotel, $mainPhoto, $galleryIds] = $this->hotelWithPhotos();
        $galleryPaths = $hotel->photos->pluck('photo_path')->all();

        $response = $this->actingAs($this->admin)->put(route('admin.hotels.update', $hotel), $this->payload([
            'name' => 'Pullman Zamzam Makkah Renovated',
            'description' => 'Deskripsi diperbarui.',
        ]));

        $response->assertRedirect(route('admin.hotels.index'));

        $hotel->refresh();
        $this->assertEquals('Pullman Zamzam Makkah Renovated', $hotel->name);
        $this->assertEquals($mainPhoto, $hotel->main_photo);
        $this->assertEqualsCanonicalizing($galleryIds, $hotel->photos()->pluck('id')->all());

        Storage::disk('public')->assertExists($mainPhoto);
        foreach ($galleryPaths as $path) {
            Storage::disk('public')->assertExists($path);
        }
    }

    public function test_3_uploading_new_gallery_photos_appends_to_existing_photos(): void
    {
        [$hotel, $mainPhoto, $galleryIds] = $this->hotelWithPhotos();

        $response = $this->actingAs($this->admin)->put(route('admin.hotels.update', $hotel), $this->payload([
            'gallery_photos' => [
                UploadedFile::fake()->image('hotel_c.jpg', 800, 600),
                UploadedFile::fake()->image('hotel_d.jpg', 800, 600),
            ],
        ]));

        $response->assertRedirect(route('admin.hotels.index'));

        $hotel->refresh();
        $this->assertEquals($mainPhoto, $hotel->main_photo);
        $this->assertCount(4, $hotel->photos);

        foreach ($galleryIds as $id) {
            $this->assertDatabaseHas('hotel_photos', ['id' => $id]);
        }
    }

    public function test_4_deleting_one_specific_photo_only_removes_that_photo(): void
    {
        [$hotel, $mainPhoto, $galleryIds] = $this->hotelWithPhotos();
        $photos = $hotel->photos()->get()->keyBy('id');
        $photoKeep = $photos->get($galleryIds[0]);
        $photoDelete = $photos->get($galleryIds[1]);

        $response = $this->actingAs($this->admin)->put(route('admin.hotels.update', $hotel), $this->payload([
            'deleted_photo_ids' => [$photoDelete->id],
        ]));

        $response->assertRedirect(route('admin.hotels.index'));

        $this->assertDatabaseHas('hotel_photos', ['id' => $photoKeep->id]);
        $this->assertDatabaseMissing('hotel_photos', ['id' => $photoDelete->id]);
        Storage::disk('public')->assertExists($photoKeep->photo_path);
        Storage::disk('public')->assertMissing($photoDelete->photo_path);
        Storage::disk('public')->assertExists($mainPhoto);
    }

    public function test_5_replacing_main_photo_deletes_old_file_and_unused_hotel_can_be_deleted(): void
    {
        [$hotel, $oldMainPhoto, $galleryIds] = $this->hotelWithPhotos();
        $galleryPaths = $hotel->photos->pluck('photo_path')->all();

        $newMainPhoto = UploadedFile::fake()->image('hotel_main_new.jpg', 800, 600);
        $this->actingAs($this->admin)->put(route('admin.hotels.update', $hotel), $this->payload([
            'main_photo' => $newMainPhoto,
        ]))->assertRedirect(route('admin.hotels.index'));

        $hotel->refresh();
        $this->assertNotEquals($oldMainPhoto, $hotel->main_photo);
        Storage::disk('public')->assertMissing($oldMainPhoto);
        Storage::disk('public')->assertExists($hotel->main_photo);

        // Hapus hotel yang tidak dipakai sub-paket aktif.
        $this->actingAs($this->admin)->delete(route('admin.hotels.destroy', $hotel))
            ->assertRedirect(route('admin.hotels.index'));

        $this->assertDatabaseMissing('hotels', ['id' => $hotel->id]);
        Storage::disk('public')->assertMissing($hotel->main_photo);
        foreach ($galleryPaths as $path) {
            Storage::disk('public')->assertMissing($path);
        }
        foreach ($galleryIds as $id) {
            $this->assertDatabaseMissing('hotel_photos', ['id' => $id]);
        }
    }
}
