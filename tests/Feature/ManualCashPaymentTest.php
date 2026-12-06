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
 * Pencatatan pembayaran manual oleh Admin:
 * - cash boleh tanpa bukti (proof_file nullable),
 * - transfer wajib bukti,
 * - transfer tanpa bukti harus ditolak validasi.
 */
class ManualCashPaymentTest extends TestCase
{
    use RefreshDatabase;

    protected User $admin;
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
            'email' => 'finance-cash@zeintour.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
        ]);

        $jamaah = User::factory()->create([
            'name' => 'Jamaah Cash',
            'email' => 'jamaah-cash@test.com',
            'phone' => '6281111111111',
            'role' => 'jamaah',
            'password' => Hash::make('password123'),
        ]);

        $package = Package::create([
            'name' => 'Paket Umrah Cash Test',
            'slug' => 'paket-umrah-cash-test',
            'price' => 30000000,
            'duration' => 12,
            'facilities' => 'Hotel *4, Tiket PP, Visa, Bus AC, Makan 3x',
            'departure_date' => now()->addMonths(2),
            'quota' => 45,
            'status' => 'aktif',
        ]);

        $this->registration = Registration::create([
            'user_id' => $jamaah->id,
            'package_id' => $package->id,
            'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
        ]);

        RegistrationMember::create([
            'registration_id' => $this->registration->id,
            'name' => 'Jamaah Cash',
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

    public function test_admin_can_record_cash_payment_without_proof_file(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_PELUNASAN,
                'payment_method' => 'cash',
                'amount' => 30000000,
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = $this->registration->payments()->latest('id')->first();
        $this->assertNotNull($payment);
        $this->assertNull($payment->proof_file);
        $this->assertEquals(Payment::STATUS_DISETUJUI, $payment->status);

        $invoice = $this->registration->fresh()->invoice;
        $this->assertEquals(0, (float) $invoice->remaining_balance);
    }

    public function test_admin_can_record_transfer_payment_with_proof_file(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'payment_method' => 'transfer',
                'amount' => 5000000,
                'proof_file' => UploadedFile::fake()->image('bukti_transfer.jpg', 600, 800),
            ]
        );

        $response->assertRedirect();
        $response->assertSessionHas('success');

        $payment = $this->registration->payments()->latest('id')->first();
        $this->assertNotNull($payment);
        $this->assertNotNull($payment->proof_file);
        Storage::disk('public')->assertExists($payment->proof_file);
        $this->assertEquals(Payment::STATUS_DISETUJUI, $payment->status);
    }

    public function test_transfer_payment_without_proof_file_is_rejected(): void
    {
        $response = $this->actingAs($this->admin)->post(
            route('admin.registrations.payments.store', $this->registration),
            [
                'type' => Payment::TYPE_DP,
                'payment_method' => 'transfer',
                'amount' => 5000000,
            ]
        );

        $response->assertSessionHasErrors('proof_file');

        $this->assertSame(0, $this->registration->payments()->count());
        $this->assertSame(
            Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            $this->registration->fresh()->status
        );
    }
}
