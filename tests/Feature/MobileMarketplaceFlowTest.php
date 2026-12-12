<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\PackageVariantPrice;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class MobileMarketplaceFlowTest extends TestCase
{
    use RefreshDatabase;

    protected Package $package;
    protected PackageVariant $variantVip;
    protected User $adminUser;
    protected User $agenUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->adminUser = User::factory()->create([
            'role' => 'admin',
            'name' => 'Administrator Zein',
            'email' => 'admin@zeintour.test',
        ]);

        $this->agenUser = User::factory()->create([
            'role' => 'agen',
            'name' => 'Agen Amanah',
            'email' => 'agen@zeintour.test',
            'is_active' => true,
            'agent_status' => 'approved',
        ]);

        $this->package = Package::create([
            'name' => 'Umrah Plus Turki 15 Hari',
            'slug' => 'umrah-plus-turki-15-hari',
            'package_type' => 'umrah',
            'duration' => 15,
            'price' => 35000000,
            'quota' => 45,
            'departure_date' => now()->addMonths(3),
            'status' => 'aktif',
            'facilities' => "Hotel Makkah ★5\nHotel Madinah ★4\nTiket Pesawat Direct",
        ]);

        $this->variantVip = PackageVariant::create([
            'package_id' => $this->package->id,
            'name' => 'VIP',
            'slug' => 'vip',
            'quota' => 15,
            'status' => 'aktif',
        ]);

        PackageVariantPrice::create([
            'package_variant_id' => $this->variantVip->id,
            'room_type' => 'quad',
            'normal_price' => 35000000,
            'is_active' => true,
            'sort_order' => 1,
        ]);

        PackageVariantPrice::create([
            'package_variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
            'normal_price' => 37000000,
            'promo_price' => 36000000,
            'is_active' => true,
            'sort_order' => 2,
        ]);
    }

    /**
     * TEST 1: Halaman detail paket memuat unified responsive layout (Shopee style) tanpa badge di bawah tab
     */
    public function test_1_package_detail_renders_both_locked_desktop_and_mobile_marketplace(): void
    {
        $response = $this->get('/paket/' . $this->package->slug);

        $response->assertStatus(200);

        // Unified layout anchors
        $response->assertSee('sec-galeri');
        $response->assertSee('sec-jadwal-pesawat');
        $response->assertSee('sec-varian');
        $response->assertSee('sec-hotel');
        $response->assertSee('sec-fasilitas');
        $response->assertSee('sec-tentang');

        // Gallery counter & indicator (Shopee Style)
        $response->assertSee('galleryPhotos.length');

        // Variant bottom sheet drawer / modal
        $response->assertSee('variantSheetOpen');

        // Sticky bottom action bar
        $response->assertSee('Mulai Dari', false);
        $response->assertSee('Daftar Sekarang');

        // Memastikan header sederhana: tombol kembali & nama paket, tanpa subtitle PT. Zein Internasional
        $response->assertSee(route('paket'));
        $response->assertSee($this->package->name);

        // Memastikan tab navigation telah dihapus seluruhnya dari tampilan
        $response->assertDontSee('#sec-galeri"');
        $response->assertDontSee('#sec-jadwal-pesawat"');
        $response->assertDontSee('#sec-hotel"');

        // Memastikan dari header h1 langsung masuk ke galeri tanpa tab/badge/subtitle
        $content = $response->getContent();
        $h1Pos = strpos($content, '<h1 class="text-sm sm:text-base font-semibold text-[#12271E] truncate">');
        $galeriPos = strpos($content, 'id="sec-galeri"', $h1Pos);
        $this->assertNotFalse($h1Pos);
        $this->assertNotFalse($galeriPos);
        
        $betweenHeaderAndGaleri = substr($content, $h1Pos, $galeriPos - $h1Pos);
        $this->assertStringNotContainsString('PT. Zein Internasional', $betweenHeaderAndGaleri);
        $this->assertStringNotContainsString('PT. Zein International', $betweenHeaderAndGaleri);
        $this->assertStringNotContainsString('VIP EXCLUSIVE', $betweenHeaderAndGaleri);
        $this->assertStringNotContainsString('UMROH REGULER SPESIAL', $betweenHeaderAndGaleri);
    }

    /**
     * TEST 2: Admin/Agen mengklik daftar pada detail paket, diteruskan ke manual registration membawa variant & room_type
     */
    public function test_2_admin_and_agen_redirection_from_detail_carries_variant_and_room_type(): void
    {
        // Admin
        $responseAdmin = $this->actingAs($this->adminUser)->get(
            '/paket/' . $this->package->slug . '/daftar?variant_id=' . $this->variantVip->id . '&room_type=triple'
        );
        $responseAdmin->assertRedirect(route('admin.manual-registration.create', [
            'package_id' => $this->package->id,
            'variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
        ]));

        // Agen
        $responseAgen = $this->actingAs($this->agenUser)->get(
            '/paket/' . $this->package->slug . '/daftar?variant_id=' . $this->variantVip->id . '&room_type=triple'
        );
        $responseAgen->assertRedirect(route('agen.manual-registration.create', [
            'package_id' => $this->package->id,
            'variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
        ]));
    }

    /**
     * TEST 3: Halaman tambah jamaah manual memuat locked desktop form dan mobile checkout marketplace form
     */
    public function test_3_manual_registration_form_renders_locked_desktop_and_mobile_checkout(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.manual-registration.create', [
            'package_id' => $this->package->id,
            'variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
        ]));

        $response->assertStatus(200);

        // Desktop form terisolasi
        $response->assertSee('id="desktop-manual-reg-form"', false);
        $response->assertSee('hidden lg:block');

        // Mobile form checkout terisolasi
        $response->assertSee('id="mobile-manual-reg-form"', false);
        $response->assertSee('mobileMembers');
        $response->assertSee('addMobileMember()');
        $response->assertSee('reviewModalOpen');
        $response->assertSee('totalEstimatedPriceFormatted');

        // Sticky bottom action docked above mobile nav
        $response->assertSee('bottom: calc(4rem + env(safe-area-inset-bottom, 0px));', false);
    }

    /**
     * TEST 4: Pendaftaran manual oleh Admin langsung menghasilkan dokumen valid dan redirect ke detail booking
     */
    public function test_4_admin_manual_registration_submission_succeeds_with_auto_valid(): void
    {
        $payload = [
            'package_id' => $this->package->id,
            'package_variant_id' => $this->variantVip->id,
            'room_type' => 'quad',
            'penanggung_jawab' => [
                'name' => 'Bapak Penanggung Jawab',
                'email' => 'pj.keluarga@zeintour.test',
                'phone' => '081234567890',
            ],
            'members' => [
                [
                    'name' => 'Jamaah Satu Admin',
                    'nik' => '3201010101010001',
                    'no_kk' => '3201010101010000',
                    'birth_place' => 'Bandung',
                    'birth_date' => '1990-01-01',
                    'gender' => 'laki-laki',
                    'relationship' => 'diri_sendiri',
                    'marital_status' => 'menikah',
                    'address' => 'Jl. Merdeka No. 1 Bandung',
                    'has_ktp' => '1',
                ],
                [
                    'name' => 'Jamaah Dua Admin',
                    'nik' => '3201010101010002',
                    'no_kk' => '3201010101010000',
                    'birth_place' => 'Bandung',
                    'birth_date' => '1992-05-15',
                    'gender' => 'perempuan',
                    'relationship' => 'istri',
                    'marital_status' => 'menikah',
                    'address' => 'Jl. Merdeka No. 1 Bandung',
                    'has_ktp' => '1',
                ],
            ],
        ];

        $response = $this->actingAs($this->adminUser)->post(
            route('admin.manual-registration.store'),
            $payload
        );

        $registration = Registration::where('created_by', $this->adminUser->id)->latest()->first();
        $this->assertNotNull($registration);

        $response->assertRedirect(route('admin.registrations.show', $registration));

        // Verifikasi dokumen jamaah langsung disetujui (Admin role rule)
        $this->assertEquals(2, $registration->members()->count());
        foreach ($registration->members as $member) {
            $this->assertEquals(RegistrationMember::DOC_STATUS_DISETUJUI, $member->document_status);
        }
    }

    /**
     * TEST 5: Pendaftaran manual oleh Agen menghasilkan dokumen pending verifikasi dan redirect ke portal agen
     */
    public function test_5_agen_manual_registration_submission_succeeds_with_pending_status(): void
    {
        $payload = [
            'package_id' => $this->package->id,
            'package_variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
            'penanggung_jawab' => [
                'name' => 'Bapak Jamaah Agen',
                'email' => 'pj.agen@zeintour.test',
                'phone' => '081298765432',
            ],
            'members' => [
                [
                    'name' => 'Jamaah Binaan Agen',
                    'nik' => '3202020202020001',
                    'no_kk' => '3202020202020000',
                    'birth_place' => 'Jakarta',
                    'birth_date' => '1985-08-20',
                    'gender' => 'laki-laki',
                    'relationship' => 'diri_sendiri',
                    'marital_status' => 'menikah',
                    'address' => 'Jl. Sudirman No. 45 Jakarta',
                    'has_ktp' => '1',
                ],
            ],
        ];

        $response = $this->actingAs($this->agenUser)->post(
            route('agen.manual-registration.store'),
            $payload
        );

        $registration = Registration::where('created_by', $this->agenUser->id)->latest()->first();
        $this->assertNotNull($registration);

        $response->assertRedirect(route('agen.bookings.show', $registration));

        // Verifikasi dokumen jamaah agen berstatus menunggu verifikasi
        $member = $registration->members()->first();
        $this->assertEquals(RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI, $member->document_status);
        $this->assertEquals(Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN, $registration->status);
    }

    /**
     * TEST 6: Detail paket memisahkan foto hotel dari gallery utama dan menampilkan logo maskapai
     */
    public function test_6_package_detail_separates_hotel_photos_and_displays_airline_logos(): void
    {
        // 1. Buat Maskapai
        $airline = \App\Models\Airline::create([
            'name' => 'Qatar Airways',
            'code' => 'QR',
            'logo' => 'airlines/logos/qatar.jpg',
            'status' => 'aktif',
        ]);
        $this->variantVip->airlines()->attach($airline->id);

        // 2. Buat Hotel Makkah & Madinah dengan Foto
        $hotelMakkah = \App\Models\Hotel::create([
            'name' => 'Hotel Al Safwah Royale Orchid',
            'city' => 'makkah',
            'star_rating' => 5,
            'distance_to_haram' => '50m ke Masjidil Haram',
            'main_photo' => 'hotels/photos/safwah.jpg',
            'status' => 'aktif',
        ]);
        \App\Models\HotelPhoto::create([
            'hotel_id' => $hotelMakkah->id,
            'photo_path' => 'hotels/photos/safwah_room.jpg',
            'caption' => 'Kamar Safwah',
            'category' => 'room',
            'sort_order' => 1,
        ]);

        $this->variantVip->update([
            'hotel_makkah_id' => $hotelMakkah->id,
        ]);

        $response = $this->get('/paket/' . $this->package->slug);
        $response->assertStatus(200);

        $content = $response->getContent();

        // 1. Verifikasi body dan main memiliki overflow-x-hidden untuk mencegah horizontal scroll pada mobile
        $this->assertStringContainsString('overflow-x-hidden', $content);

        // 2. Verifikasi galleryPhotos Alpine getter TIDAK memuat hotel_makkah_photos atau hotel_madinah_photos
        $this->assertStringNotContainsString('this.activeVariant.hotel_makkah_photos', $content);
        $this->assertStringNotContainsString('this.activeVariant.hotel_madinah_photos', $content);

        // 3. Verifikasi Foto Hotel hanya berada di section Hotel & Penginapan
        $response->assertSee('sec-hotel');
        $response->assertSee('Hotel & Penginapan', false);
        $response->assertSee('Hotel Al Safwah Royale Orchid');
        $response->assertSee('safwah_room.jpg');

        // 4. Verifikasi Logo Maskapai dan Kode IATA ditampilkan
        $response->assertSee('Qatar Airways');
        $response->assertSee('sec-jadwal-pesawat');
        $response->assertSee('Maskapai Penerbangan');
        $response->assertSee('qatar.jpg');
    }
}
