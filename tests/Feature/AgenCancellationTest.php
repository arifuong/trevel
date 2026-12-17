<?php

namespace Tests\Feature;

use App\Contracts\WhatsAppNotificationInterface;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AgenCancellationTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $agen1;
    protected User $agen2;
    protected User $jamaah;
    protected Package $package;
    protected Registration $registration;
    protected RegistrationMember $member1;
    protected RegistrationMember $member2;

    protected function setUp(): void
    {
        parent::setUp();

        // 1. Mock WhatsApp Notification
        $mockWhatsapp = $this->createMock(WhatsAppNotificationInterface::class);
        $mockWhatsapp->method('sendMessage')->willReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $mockWhatsapp);

        // 2. Setup Admin
        $this->admin = User::factory()->agen()->create([
            'name' => 'Admin Operasional',
            'email' => 'admin@zeintour.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        // 3. Setup Agen 1
        $this->agen1 = User::factory()->agen()->create([
            'name' => 'Agen Sukses Berkah',
            'email' => 'agen1@zeintour.com',
            'phone' => '081234567891',
            'role' => 'agen',
            'password' => Hash::make('password123'),
        ]);

        // 4. Setup Agen 2
        $this->agen2 = User::factory()->agen()->create([
            'name' => 'Agen Barokah Tour',
            'email' => 'agen2@zeintour.com',
            'phone' => '081234567892',
            'role' => 'agen',
            'password' => Hash::make('password123'),
        ]);

        // 5. Setup Jamaah User
        $this->jamaah = User::factory()->agen()->create([
            'name' => 'Bambang Sudibyo',
            'email' => 'bambang@example.com',
            'phone' => '081299887766',
            'role' => 'jamaah',
            'password' => Hash::make('password123'),
        ]);

        // 6. Setup Package
        $this->package = Package::create([
            'name' => 'Umrah Reguler Awal Musim (9 Hari)',
            'slug' => 'umrah-reguler-awal-musim-9-hari',
            'price' => 30000000,
            'duration' => 9,
            'facilities' => 'Hotel *5, Bus AC, Visa, Tiket PP',
            'departure_date' => now()->addMonths(2),
            'quota' => 45,
            'status' => 'aktif',
        ]);

        // 7. Setup Registration created by Agen 1
        $this->registration = Registration::create([
            'registration_number' => 'REG-AGEN-TEST-001',
            'user_id' => $this->jamaah->id,
            'created_by' => $this->agen1->id,
            'agent_id' => $this->agen1->id,
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            'step_number' => 2,
        ]);

        $this->member1 = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Bambang Sudibyo',
            'birth_place' => 'Jakarta',
            'birth_date' => '1985-01-01',
            'gender' => 'laki-laki',
            'nik' => '3171010101850001',
            'no_kk' => '3171010101850002',
            'relationship' => 'diri_sendiri',
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        $this->member2 = RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Siti Khadijah',
            'birth_place' => 'Jakarta',
            'birth_date' => '1988-03-10',
            'gender' => 'perempuan',
            'nik' => '3171010103880001',
            'no_kk' => '3171010101850002',
            'relationship' => 'istri',
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        Invoice::create([
            'registration_id' => $this->registration->id,
            'total_price' => 60000000,
            'total_paid' => 10000000,
            'remaining_balance' => 50000000,
            'due_date' => now()->addDays(7),
            'status' => 'belum_lunas',
        ]);
    }

    public function test_agen_can_view_cancellation_button_on_own_booking(): void
    {
        $response = $this->actingAs($this->agen1)
            ->get(route('agen.bookings.show', $this->registration));

        $response->assertStatus(200);
        $response->assertSee('Ajukan Pembatalan');
        $response->assertSee('Bambang Sudibyo');
        $response->assertSee('Siti Khadijah');
    }

    public function test_agen_can_request_full_booking_cancellation(): void
    {
        $response = $this->actingAs($this->agen1)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'full',
                'reason' => 'Jamaah keluarga mengalami musibah sakit dan meminta pembatalan seluruhnya.',
            ]);

        $response->assertRedirect(route('agen.bookings.show', $this->registration));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('registration_cancellations', [
            'registration_id' => $this->registration->id,
            'registration_member_id' => null,
            'user_id' => $this->agen1->id,
            'status' => RegistrationCancellation::STATUS_PENDING,
            'reason' => 'Jamaah keluarga mengalami musibah sakit dan meminta pembatalan seluruhnya.',
        ]);

        $this->assertEquals(RegistrationCancellation::STATUS_PENDING, $this->registration->fresh()->cancellation_status);
        $this->assertTrue($this->registration->fresh()->hasPendingFullCancellation());
    }

    public function test_agen_can_request_partial_cancellation_for_specific_member(): void
    {
        $response = $this->actingAs($this->agen1)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'partial',
                'registration_member_id' => $this->member2->id,
                'reason' => 'Istri jamaah ada tugas mendadak sehingga hanya istri yang batal berangkat.',
            ]);

        $response->assertRedirect(route('agen.bookings.show', $this->registration));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('registration_cancellations', [
            'registration_id' => $this->registration->id,
            'registration_member_id' => $this->member2->id,
            'user_id' => $this->agen1->id,
            'status' => RegistrationCancellation::STATUS_PENDING,
        ]);

        $this->assertTrue($this->member2->fresh()->hasPendingCancellation());
        $this->assertFalse($this->member1->fresh()->hasPendingCancellation());
        // Pembatalan parsial tidak mengubah cancellation_status seluruh pendaftaran
        $this->assertNull($this->registration->fresh()->cancellation_status);
    }

    public function test_agen_cannot_request_cancellation_for_other_agent_booking(): void
    {
        $response = $this->actingAs($this->agen2)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'full',
                'reason' => 'Mencoba membatalkan booking agen lain secara ilegal.',
            ]);

        $response->assertStatus(403);
        $this->assertDatabaseMissing('registration_cancellations', [
            'registration_id' => $this->registration->id,
            'user_id' => $this->agen2->id,
        ]);
    }

    public function test_duplicate_cancellation_request_is_prevented(): void
    {
        // 1. Submit pengajuan full pertama kali
        $this->actingAs($this->agen1)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'full',
                'reason' => 'Pengajuan pembatalan pertama.',
            ]);

        $this->assertDatabaseCount('registration_cancellations', 1);

        // 2. Submit ulang pengajuan full saat yang pertama masih pending
        $response = $this->actingAs($this->agen1)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'full',
                'reason' => 'Pengajuan pembatalan kedua ganda.',
            ]);

        $response->assertSessionHas('warning');
        // Pastikan tidak ada duplikasi data di database
        $this->assertDatabaseCount('registration_cancellations', 1);
    }

    public function test_duplicate_partial_cancellation_request_is_prevented(): void
    {
        // 1. Submit partial cancellation untuk member 2
        $this->actingAs($this->agen1)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'partial',
                'registration_member_id' => $this->member2->id,
                'reason' => 'Pengajuan pembatalan member 2 pertama kali.',
            ]);

        $this->assertDatabaseCount('registration_cancellations', 1);

        // 2. Submit ulang partial cancellation untuk member 2 yang sama
        $response = $this->actingAs($this->agen1)
            ->post(route('agen.bookings.cancel', $this->registration), [
                'cancellation_type' => 'partial',
                'registration_member_id' => $this->member2->id,
                'reason' => 'Pengajuan pembatalan ganda member 2.',
            ]);

        $response->assertSessionHas('warning');
        $this->assertDatabaseCount('registration_cancellations', 1);
    }

    public function test_admin_sees_agen_badge_and_scope_on_cancellations_index(): void
    {
        // Agen 1 mengajukan pembatalan parsial untuk member 2
        RegistrationCancellation::create([
            'registration_id' => $this->registration->id,
            'registration_member_id' => $this->member2->id,
            'user_id' => $this->agen1->id,
            'reason' => 'Pembatalan parsial oleh agen.',
            'status' => RegistrationCancellation::STATUS_PENDING,
            'requested_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->get(route('admin.cancellations.index'));

        $response->assertStatus(200);
        $response->assertSee('Diajukan oleh: Agen ' . $this->agen1->name, false);
        $response->assertSee('Pembatalan Jamaah:');
        $response->assertSee($this->member2->name);
    }

    public function test_admin_approving_agen_cancellation_sends_whatsapp_to_agen(): void
    {
        $mockWhatsapp = $this->createMock(WhatsAppNotificationInterface::class);
        // Expect sendMessage dipanggil untuk jamaah DAN agen
        $mockWhatsapp->expects($this->atLeast(2))
            ->method('sendMessage')
            ->willReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $mockWhatsapp);

        $cancellation = RegistrationCancellation::create([
            'registration_id' => $this->registration->id,
            'registration_member_id' => null,
            'user_id' => $this->agen1->id,
            'reason' => 'Alasan pembatalan oleh agen.',
            'fee_amount' => 0,
            'refund_amount' => 0,
            'status' => RegistrationCancellation::STATUS_PENDING,
            'requested_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.cancellations.verify', $cancellation), [
                'action' => 'approve',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $cancellation->refresh();
        $this->assertEquals(RegistrationCancellation::STATUS_APPROVED, $cancellation->status);
        $this->assertEquals(Registration::STATUS_DIBATALKAN, $this->registration->fresh()->status);
    }

    public function test_admin_rejecting_agen_cancellation_sends_whatsapp_to_agen(): void
    {
        $mockWhatsapp = $this->createMock(WhatsAppNotificationInterface::class);
        $mockWhatsapp->expects($this->atLeast(2))
            ->method('sendMessage')
            ->willReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $mockWhatsapp);

        $cancellation = RegistrationCancellation::create([
            'registration_id' => $this->registration->id,
            'registration_member_id' => null,
            'user_id' => $this->agen1->id,
            'reason' => 'Alasan pembatalan oleh agen.',
            'status' => RegistrationCancellation::STATUS_PENDING,
            'requested_at' => now(),
        ]);

        $response = $this->actingAs($this->admin)
            ->post(route('admin.cancellations.verify', $cancellation), [
                'action' => 'reject',
                'rejection_reason' => 'Dokumen visa dan tiket non-refundable sudah diterbitkan oleh maskapai.',
            ]);

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $cancellation->refresh();
        $this->assertEquals(RegistrationCancellation::STATUS_REJECTED, $cancellation->status);
        $this->assertEquals('Dokumen visa dan tiket non-refundable sudah diterbitkan oleh maskapai.', $cancellation->rejection_reason);
    }

    public function test_agen_cannot_approve_or_reject_cancellations(): void
    {
        $cancellation = RegistrationCancellation::create([
            'registration_id' => $this->registration->id,
            'registration_member_id' => null,
            'user_id' => $this->agen1->id,
            'reason' => 'Alasan pembatalan.',
            'status' => RegistrationCancellation::STATUS_PENDING,
            'requested_at' => now(),
        ]);

        $response = $this->actingAs($this->agen1)
            ->post(route('admin.cancellations.verify', $cancellation), [
                'action' => 'approve',
            ]);

        // Agen trying to access admin endpoint is blocked by AdminMiddleware
        $response->assertRedirect(route('login'));

        $responseJson = $this->actingAs($this->agen1)
            ->postJson(route('admin.cancellations.verify', $cancellation), [
                'action' => 'approve',
            ]);

        $responseJson->assertStatus(403);
    }
}
