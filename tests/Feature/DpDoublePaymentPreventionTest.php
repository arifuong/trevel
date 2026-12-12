<?php

namespace Tests\Feature;

use App\Contracts\WhatsAppNotificationInterface;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/**
 * Mencegah pencatatan DP ganda pada seluruh jalur pembayaran:
 * - unggah bukti oleh Jamaah,
 * - unggah bukti oleh Agen,
 * - pencatatan manual oleh Admin,
 * - serta persetujuan verifikasi admin.
 */
class DpDoublePaymentPreventionTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
    protected User $agen;
    protected User $jamaah;
    protected Package $package;
    protected Registration $registration;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');

        $mockWhatsapp = $this->createMock(WhatsAppNotificationInterface::class);
        $mockWhatsapp->method('sendMessage')->willReturn(true);
        $this->app->instance(WhatsAppNotificationInterface::class, $mockWhatsapp);

        $this->admin = User::factory()->create([
            'name' => 'Admin Keuangan',
            'email' => 'admin-dp-guard@zeintour.com',
            'role' => 'admin',
            'is_active' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->agen = User::factory()->create([
            'name' => 'Agen Mitra',
            'email' => 'agen-dp-guard@zeintour.com',
            'role' => 'agen',
            'is_active' => true,
            'agent_status' => 'approved',
            'password' => Hash::make('password123'),
        ]);

        $this->jamaah = User::factory()->create([
            'name' => 'Jamaah DP',
            'email' => 'jamaah-dp-guard@test.com',
            'phone' => '6281111111111',
            'role' => 'jamaah',
            'is_active' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->package = Package::create([
            'name' => 'Paket Umrah Uji DP Ganda',
            'slug' => 'paket-umrah-uji-dp-ganda',
            'price' => 30000000,
            'duration' => 12,
            'facilities' => 'Hotel *4, Tiket PP, Visa, Bus AC, Makan 3x',
            'departure_date' => now()->addMonths(2),
            'quota' => 45,
            'status' => 'aktif',
        ]);

        $this->registration = Registration::create([
            'user_id' => $this->jamaah->id,
            'agent_id' => $this->agen->id,
            'created_by' => $this->agen->id,
            'registration_source' => 'agen',
            'package_id' => $this->package->id,
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Jamaah DP',
            'nik' => '3201010101010001',
            'no_kk' => '3201010101010002',
            'relationship' => 'diri_sendiri',
            'document_status' => RegistrationMember::DOC_STATUS_DISETUJUI,
        ]);

        Invoice::create([
            'registration_id' => $this->registration->id,
            'total_price' => 30000000,
            'total_paid' => 0,
            'remaining_balance' => 30000000,
            'due_date' => now()->addDays(7),
        ]);
    }

    private function makeDp(string $status, int $amount = 5000000, ?string $rejectionReason = null): Payment
    {
        return Payment::create([
            'registration_id' => $this->registration->id,
            'type' => Payment::TYPE_DP,
            'amount' => $amount,
            'proof_file' => 'payments/dp/proof.jpg',
            'status' => $status,
            'rejection_reason' => $rejectionReason,
            'rejected_at' => $status === Payment::STATUS_DITOLAK ? now() : null,
        ]);
    }

    private function jamaahDpPayload(): array
    {
        return [
            'amount' => 5000000,
            'proof_file' => UploadedFile::fake()->image('bukti_dp.jpg', 600, 800),
        ];
    }

    public function test_jamaah_can_submit_first_dp(): void
    {
        $response = $this->actingAs($this->jamaah)
            ->post(route('jamaah.payment.dp.store'), $this->jamaahDpPayload());

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('success');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
        $this->assertSame(
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
            $this->registration->fresh()->status
        );
    }

    public function test_jamaah_cannot_submit_second_dp_while_first_is_pending(): void
    {
        $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $response = $this->actingAs($this->jamaah)
            ->post(route('jamaah.payment.dp.store'), $this->jamaahDpPayload());

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('warning');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
        $this->assertSame(
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
            $this->registration->fresh()->status
        );
    }

    public function test_jamaah_cannot_submit_second_dp_after_first_is_approved(): void
    {
        $this->makeDp(Payment::STATUS_DISETUJUI);
        $this->registration->update(['status' => Registration::STATUS_JAMAAH]);

        $response = $this->actingAs($this->jamaah)
            ->post(route('jamaah.payment.dp.store'), $this->jamaahDpPayload());

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('warning');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_jamaah_can_retry_dp_after_previous_dp_was_rejected(): void
    {
        $this->makeDp(Payment::STATUS_DITOLAK, 5000000, 'Bukti transfer buram.');

        $response = $this->actingAs($this->jamaah)
            ->post(route('jamaah.payment.dp.store'), $this->jamaahDpPayload());

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('success');

        // DP lama yang ditolak tetap tersimpan sebagai riwayat.
        $this->assertSame(2, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
        $this->assertSame(1, $this->registration->payments()
            ->where('type', Payment::TYPE_DP)
            ->where('status', Payment::STATUS_MENUNGGU_VERIFIKASI)
            ->count());
    }

    public function test_agen_can_submit_first_dp_and_retry_after_rejection(): void
    {
        $first = $this->actingAs($this->agen)->post(
            route('agen.bookings.payment.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_agen_awal.jpg', 600, 800),
            ]
        );
        $first->assertSessionHas('success');
        $this->assertSame(Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP, $this->registration->fresh()->status);

        // Admin menolak DP pertama.
        $payment = $this->registration->payments()->where('type', Payment::TYPE_DP)->latest('id')->first();
        $this->actingAs($this->admin)->post(route('admin.payments.verify', $payment), [
            'action' => 'reject',
            'rejection_reason' => 'Nominal tidak sesuai.',
        ])->assertRedirect();
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP]);

        // Agen boleh mengirim DP baru setelah penolakan.
        $retry = $this->actingAs($this->agen)->post(
            route('agen.bookings.payment.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_agen_ulang.jpg', 600, 800),
            ]
        );
        $retry->assertSessionHas('success');

        $this->assertSame(2, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_admin_can_retry_dp_after_previous_dp_was_rejected(): void
    {
        $this->makeDp(Payment::STATUS_DITOLAK, 5000000, 'Bukti tidak valid.');

        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'payment_method' => 'cash',
                'amount' => 5000000,
            ]
        );

        $response->assertSessionHas('success');

        $this->assertSame(2, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
        $this->assertSame(1, $this->registration->payments()
            ->where('type', Payment::TYPE_DP)
            ->where('status', Payment::STATUS_DISETUJUI)
            ->count());
    }

    public function test_two_rapid_duplicate_jamaah_submissions_only_create_one_dp(): void
    {
        // Meniru double-click: dua permintaan dikirim berurutan tanpa jeda.
        $first = $this->actingAs($this->jamaah)
            ->post(route('jamaah.payment.dp.store'), $this->jamaahDpPayload());
        $second = $this->actingAs($this->jamaah)
            ->post(route('jamaah.payment.dp.store'), $this->jamaahDpPayload());

        $first->assertRedirect(route('jamaah.my-registration'));
        $second->assertRedirect(route('jamaah.my-registration'));
        // Permintaan terakhir harus ditolak dengan pesan yang jelas.
        $second->assertSessionHas('warning');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_agen_cannot_record_second_dp_while_first_is_pending(): void
    {
        $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $response = $this->actingAs($this->agen)->post(
            route('agen.bookings.payment.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_agen.jpg', 600, 800),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_agen_cannot_record_second_dp_after_first_is_approved(): void
    {
        $this->makeDp(Payment::STATUS_DISETUJUI);
        $this->registration->update(['status' => Registration::STATUS_JAMAAH]);

        $response = $this->actingAs($this->agen)->post(
            route('agen.bookings.payment.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_agen2.jpg', 600, 800),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_admin_cannot_record_second_dp_while_first_is_pending(): void
    {
        $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'payment_method' => 'transfer',
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_admin.jpg', 600, 800),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_super_admin_also_cannot_record_second_dp_while_first_is_pending(): void
    {
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin DP',
            'email' => 'superadmin-dp-guard@zeintour.com',
            'role' => 'super_admin',
            'is_active' => true,
            'password' => Hash::make('password123'),
        ]);

        $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $response = $this->actingAs($superAdmin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'payment_method' => 'transfer',
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_superadmin.jpg', 600, 800),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('error');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
    }

    public function test_admin_can_still_record_pelunasan_when_dp_is_active(): void
    {
        $this->makeDp(Payment::STATUS_DISETUJUI);
        $this->registration->update(['status' => Registration::STATUS_JAMAAH]);

        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_PELUNASAN,
                'payment_method' => 'cash',
                'amount' => 5000000,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_DP)->count());
        $this->assertSame(1, $this->registration->payments()->where('type', Payment::TYPE_PELUNASAN)->count());
    }

    public function test_admin_cannot_approve_second_dp_when_another_dp_already_approved(): void
    {
        // Skenario data lama: dua DP pending sudah terlanjur ada.
        $first = $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $second = $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI, 6000000);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $this->actingAs($this->admin)->post(route('admin.payments.verify', $first), [
            'action' => 'approve',
        ])->assertSessionHas('success');

        $response = $this->actingAs($this->admin)->post(route('admin.payments.verify', $second), [
            'action' => 'approve',
        ]);

        $response->assertSessionHas('error');

        $this->assertSame(Payment::STATUS_DISETUJUI, $first->fresh()->status);
        $this->assertSame(Payment::STATUS_MENUNGGU_VERIFIKASI, $second->fresh()->status);
    }

    public function test_jamaah_dp_page_redirects_when_active_dp_exists(): void
    {
        $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $response = $this->actingAs($this->jamaah)->get(route('jamaah.payment.dp'));

        $response->assertRedirect(route('jamaah.my-registration'));
        $response->assertSessionHas('warning');
    }

    public function test_agen_payment_page_hides_dp_option_when_active_dp_exists(): void
    {
        $this->makeDp(Payment::STATUS_MENUNGGU_VERIFIKASI);
        $this->registration->update(['status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP]);

        $response = $this->actingAs($this->agen)
            ->get(route('agen.bookings.payment.create', $this->registration));

        $response->assertOk();
        $response->assertSee('DP sudah tercatat');
    }
}
