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
            'name' => 'Muhammad Fauzan',
            'email' => 'agen@zeintour.test',
            'phone' => '081299887766',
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
     * TEST 1: Halaman detail paket memakai layout Dream Tour (breadcrumb, hero,
     * highlight, hotel, maskapai, jadwal, itinerary, include/exclude, sidebar booking,
     * dan bar booking mobile).
     */
    public function test_1_package_detail_renders_both_locked_desktop_and_mobile_marketplace(): void
    {
        $response = $this->get('/paket/' . $this->package->slug);

        $response->assertStatus(200);

        // Anchor section utama
        $response->assertSee('sec-galeri');
        $response->assertSee('sec-hotel');
        $response->assertSee('sec-jadwal-pesawat');
        $response->assertSee('sec-varian');
        $response->assertSee('sec-fasilitas');
        $response->assertSee('sec-tentang');

        // Konten utama bergaya Dream Tour
        $response->assertSee($this->package->name);
        $response->assertSee('Durasi Trip');
        $response->assertSee('Hotel & Akomodasi');
        $response->assertSee('Informasi Penerbangan');
        $response->assertSee('Jadwal Keberangkatan');
        $response->assertSee('Itinerari Perjalanan');
        $response->assertSee('Sudah Termasuk');
        $response->assertSee('Tidak Termasuk');
        $response->assertSee('Yang Perlu Dibawa');

        // Sidebar booking & CTA
        $response->assertSee('Harga Paket');
        $response->assertSee('Pilih tipe kamar yang sesuai');
        $response->assertSee('Daftar Sekarang');
        $response->assertSee('Konsultasi Dulu');
        $response->assertSee(route('paket'));
        $response->assertSee('/paket/' . $this->package->slug . '/daftar');

        // Kalender & bottom sheet varian (mobile)
        $response->assertSee('Lihat Kalender');
        $response->assertSee('Kalender Keberangkatan');
        $response->assertSee('variantSheetOpen');

        // Breadcrumb & hero
        $response->assertSee('breadcrumb-wrap');
        $response->assertSee('pkg-hero');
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
     * TEST 3: Halaman tambah jamaah manual (Admin, Super Admin, Agen) memakai alur pendaftaran terpadu yang sama dengan Jamaah
     */
    public function test_3_manual_registration_form_renders_locked_desktop_and_mobile_checkout(): void
    {
        $response = $this->actingAs($this->adminUser)->get(route('admin.manual-registration.create', [
            'package_id' => $this->package->id,
            'variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
        ]));

        $response->assertStatus(200);

        // Alur form 4-langkah terpadu yang sama dengan Jamaah
        $response->assertSee('id="registrationFormElement"', false);
        $response->assertSee('registrationForm(', false);
        $response->assertSee('showReviewModal');
        $response->assertSee('showAgreementModal');
        $response->assertSee('calculateTotalFormatted');
        $response->assertSee('name="registration_source"', false);
        $response->assertSee('name="penanggung_jawab[email]"', false);
        $response->assertSee('name="penanggung_jawab[phone]"', false);

        // Agen juga memakai alur 4-langkah yang sama (tanpa sumber pendaftaran admin)
        $agenResponse = $this->actingAs($this->agenUser)->get(route('agen.manual-registration.create', [
            'package_id' => $this->package->id,
            'variant_id' => $this->variantVip->id,
            'room_type' => 'triple',
        ]));

        $agenResponse->assertStatus(200);
        $agenResponse->assertSee('id="registrationFormElement"', false);
        $agenResponse->assertSee('registrationForm(', false);
        $agenResponse->assertSee('name="penanggung_jawab[email]"', false);
        $agenResponse->assertDontSee('name="registration_source"', false);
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
            'registration_source' => 'walk_in',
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
        $this->assertEquals(1, $registration->members()->count());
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
        $this->assertStringContainsString('overflow-x-clip', $content);

        // 2. Verifikasi galleryPhotos Alpine getter TIDAK memuat hotel_makkah_photos atau hotel_madinah_photos
        $this->assertStringNotContainsString('this.activeVariant.hotel_makkah_photos', $content);
        $this->assertStringNotContainsString('this.activeVariant.hotel_madinah_photos', $content);

        // 3. Verifikasi Foto Hotel hanya berada di section Hotel & Akomodasi
        $response->assertSee('sec-hotel');
        $response->assertSee('Hotel & Akomodasi');
        $response->assertSee('Hotel Al Safwah Royale Orchid');
        $response->assertSee('safwah_room.jpg');

        // 4. Verifikasi Logo Maskapai dan Kode IATA ditampilkan
        $response->assertSee('Qatar Airways');
        $response->assertSee('Informasi Penerbangan');
        $response->assertSee('Maskapai');
        $response->assertSee('qatar.jpg');
    }
}
