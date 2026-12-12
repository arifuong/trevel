<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\AuditLog;
use App\Contracts\WhatsAppNotificationInterface;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function __construct(
        private WhatsAppNotificationInterface $whatsapp
    ) {}

    /**
     * Tampilkan daftar pembayaran yang perlu diverifikasi admin.
     * PRD Section 6.7
     */
    public function index(Request $request)
    {
        $query = Payment::with([
            'registration.user',
            'registration.package',
            'registration.invoice',
            'rejectedBy',
            'verifiedBy',
            'uploadedBy',
        ])->latest();

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $payments = $query->paginate(15)->withQueryString();

        return view('admin.payments.index', [
            'payments' => $payments,
            'totalPayments' => Payment::count(),
            'pendingPaymentsCount' => Payment::where('status', Payment::STATUS_MENUNGGU_VERIFIKASI)->count(),
            'approvedPaymentsCount' => Payment::where('status', Payment::STATUS_DISETUJUI)->count(),
        ]);
    }

    /**
     * Verifikasi bukti pembayaran oleh admin (Approve / Reject).
     * PRD Section 6.5, 6.7, 6.8, 9, 10, 11:
     * - Saat DP disetujui: ubah status jadi "Jamaah", update invoice, kirim WA, buat record perlengkapan
     * - Saat Pelunasan bertahap disetujui: ubah status jadi "Cicilan Pelunasan" atau "Lunas" jika lunas
     * - Saat LUNAS: kirim notifikasi WhatsApp ucapan selamat sesuai PRD
     */
    public function verify(Request $request, Payment $payment)
    {
        $request->validate([
            'action' => ['required', 'in:approve,reject'],
            'rejection_reason' => [
                'required_if:action,reject',
                function ($attribute, $value, $fail) use ($request) {
                    if ($request->action === 'reject' && (!is_string($value) || trim($value) === '')) {
                        $fail('Alasan penolakan bukti pembayaran wajib diisi.');
                    }
                },
                'nullable',
                'string',
                'max:500',
            ],
        ], [
            'action.required' => 'Aksi verifikasi harus ditentukan.',
            'action.in' => 'Aksi verifikasi tidak valid.',
            'rejection_reason.required_if' => 'Alasan penolakan bukti pembayaran wajib diisi.',
            'rejection_reason.required' => 'Alasan penolakan bukti pembayaran wajib diisi.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 500 karakter.',
        ]);

        DB::beginTransaction();

        try {
            // Kunci pembayaran & pendaftaran agar verifikasi ganda/bersamaan tidak
            // menghasilkan dua DP yang sama-sama disetujui.
            $payment = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();
            $registration = Registration::whereKey($payment->registration_id)
                ->lockForUpdate()
                ->firstOrFail();

            $wasBerangkat = $registration->status === Registration::STATUS_BERANGKAT;
            $user = $registration->user;
            $package = $registration->package;
            $jamaahName = $registration->members()->value('name') ?? $user?->name ?? 'Jamaah';

            if ($request->action === 'approve') {
                // Tolak persetujuan DP kedua jika sudah ada DP lain yang disetujui.
                if ($payment->type === Payment::TYPE_DP && Payment::hasApprovedDp($registration->id, $payment->id)) {
                    DB::rollBack();
                    return back()->with('error', 'Pembayaran DP lain untuk pendaftaran ini sudah disetujui. DP ganda tidak dapat disetujui.');
                }

                // 1. Update status pembayaran & audit timestamps
                $payment->update([
                    'status' => Payment::STATUS_DISETUJUI,
                    'rejection_reason' => null,
                    'verified_by' => auth()->id(),
                    'verified_at' => Carbon::now(),
                    'rejected_by' => null,
                    'rejected_at' => null,
                ]);

                // 2. Hitung ulang total pembayaran yang sudah disetujui
                $totalPaid = (float) $registration->payments()
                    ->where('status', Payment::STATUS_DISETUJUI)
                    ->sum('amount');

                // 3. Update Invoice (dikunci agar verifikasi bersamaan tetap konsisten)
                $invoice = $registration->invoice()->lockForUpdate()->first();
                if (!$invoice) {
                    $totalPrice = $registration->calculateOfficialTotalPrice();
                    $invoice = Invoice::create([
                        'registration_id' => $registration->id,
                        'total_price' => $totalPrice,
                        'total_paid' => $totalPaid,
                        'remaining_balance' => max(0, $totalPrice - $totalPaid),
                        'due_date' => Carbon::now()->addDays(7),
                    ]);
                } else {
                    $remaining = max(0, (float) $invoice->total_price - $totalPaid);
                    $invoice->update([
                        'total_paid' => $totalPaid,
                        'remaining_balance' => $remaining,
                    ]);
                }

                $isFullyPaid = $invoice->remaining_balance <= 0;

                // 4. Update status registrasi sesuai alur 8 Tahap Persiapan Ibadah.
                // Status BERANGKAT bersifat final: pembayaran & invoice tetap diproses,
                // tetapi status pendaftaran tidak boleh berubah.
                if ($wasBerangkat) {
                    // Status pendaftaran dipertahankan.
                } elseif ($isFullyPaid) {
                    $registration->update([
                        'status' => Registration::STATUS_LUNAS,
                    ]);

                    // Otomatis transisi ke MENUNGGU_KELENGKAPAN_KEBERANGKATAN atau BERANGKAT
                    $bookingStatusService = app(\App\Services\BookingStatusService::class);
                    $bookingStatusService->evaluateStatus($registration);
                } elseif ($payment->type === Payment::TYPE_DP) {
                    $registration->update([
                        'status' => Registration::STATUS_JAMAAH,
                    ]);
                } else {
                    $registration->update([
                        'status' => Registration::STATUS_CICILAN_PELUNASAN,
                    ]);
                }

                // 5. Otomatis Generate/Update Dokumen Excel Resmi (Kwitansi & Invoice)
                try {
                    $excelDocService = app(\App\Services\ExcelDocumentService::class);
                    $excelDocService->generateReceipt($payment->fresh());
                    $excelDocService->generateInvoice($registration->fresh());
                } catch (\Throwable $e) {
                    \Illuminate\Support\Facades\Log::error('Gagal generate dokumen Excel: ' . $e->getMessage());
                }

                // 6. Kirim Notifikasi WhatsApp Sesuai PRD
                $formattedAmount = 'Rp ' . number_format((float) $payment->amount, 0, ',', '.');
                $formattedTotalPaid = 'Rp ' . number_format((float) $invoice->total_paid, 0, ',', '.');
                $formattedRemaining = 'Rp ' . number_format((float) $invoice->remaining_balance, 0, ',', '.');
                $regId = $registration->registration_number;

                if ($isFullyPaid) {
                    // Pesan WhatsApp Selamat Lunas
                    $waMessage = "Assalamu'alaikum Wr. Wb. {$jamaahName},\n\n" .
                        "Alhamdulillah wa syukurillah, pembayaran paket {$package->name} Anda ({$regId}) telah LUNAS SEPENUHNYA dengan total pembayaran {$formattedTotalPaid}.\n\n" .
                        "Selamat! Anda telah menyelesaikan seluruh administrasi pembayaran ibadah Umrah/Haji bersama PT. Zein Internasional.\n\n" .
                        "Tim kami akan segera menghubungi Anda untuk koordinasi bimbingan manasik dan jadwal persiapan ibadah Anda.\n\n" .
                        "Jazakumullah khairan katsiran atas kepercayaan Anda.\n" .
                        "PT. Zein Internasional";
                } elseif ($payment->type === Payment::TYPE_DP) {
                    // Pesan WhatsApp DP Disetujui
                    $waMessage = "Assalamu'alaikum Wr. Wb. {$jamaahName},\n\n" .
                        "Alhamdulillah, pembayaran DP Anda sebesar {$formattedAmount} untuk pendaftaran {$package->name} telah BERHASIL DIVERIFIKASI dan DISETUJUI oleh tim PT. Zein Internasional.\n\n" .
                        "📋 Nomor Registrasi: {$regId}\n" .
                        "🕋 Status Anda: Resmi Terdaftar sebagai Jamaah\n" .
                        "💰 Sisa Tagihan Pelunasan: {$formattedRemaining}\n\n" .
                        "Invoice dan kuitansi resmi telah diperbarui di dashboard Anda. Silakan pantau persiapan keberangkatan ibadah Anda melalui sistem.\n\n" .
                        "Jazakumullah khairan katsiran.\n" .
                        "PT. Zein Internasional";
                } else {
                    // Pesan WhatsApp Cicilan Bertahap Disetujui
                    $waMessage = "Assalamu'alaikum Wr. Wb. {$jamaahName},\n\n" .
                        "Alhamdulillah, setoran cicilan pelunasan Anda sebesar {$formattedAmount} untuk paket {$package->name} ({$regId}) telah BERHASIL DIVERIFIKASI.\n\n" .
                        "💵 Total Terbayar: {$formattedTotalPaid}\n" .
                        "💰 Sisa Tagihan: {$formattedRemaining}\n\n" .
                        "Terima kasih atas setoran Anda. Pantau saldo tabungan pelunasan Anda di sistem.\n\n" .
                        "PT. Zein Internasional";
                }

                $this->sendPaymentNotification($registration, $user, $waMessage);

                DB::commit();

                AuditLog::record('payment_verified', "Pembayaran {$payment->receipt_number} sebesar Rp " . number_format((float) $payment->amount, 0, ',', '.') . " diverifikasi.", $payment);

                $successMsg = $wasBerangkat
                    ? "Pembayaran sebesar {$formattedAmount} disetujui. Status pendaftaran tetap 'Siap Berangkat' dan notifikasi WhatsApp telah dikirim."
                    : ($isFullyPaid
                        ? "Pembayaran sebesar {$formattedAmount} disetujui. Tagihan telah LUNAS! Status registrasi otomatis berubah menjadi 'Lunas' dan notifikasi WhatsApp ucapan selamat telah dikirim."
                        : "Pembayaran sebesar {$formattedAmount} berhasil disetujui. Sisa tagihan: {$formattedRemaining}. Notifikasi WhatsApp telah dikirim.");

                return back()->with('success', $successMsg);

            } else {
                // Reject Action
                $payment->update([
                    'status' => Payment::STATUS_DITOLAK,
                    'rejection_reason' => trim($request->rejection_reason),
                    'rejected_by' => auth()->id(),
                    'rejected_at' => Carbon::now(),
                    'verified_by' => null,
                    'verified_at' => null,
                ]);

                // Jika DP ditolak, kembalikan status pendaftaran ke menunggu_pembayaran_dp
                // agar jamaah bisa upload ulang. Status BERANGKAT tidak boleh mundur.
                if ($payment->type === Payment::TYPE_DP && !$wasBerangkat) {
                    $registration->update([
                        'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                    ]);
                }

                DB::commit();

                AuditLog::record('payment_rejected', "Pembayaran {$payment->id} ditolak: " . trim($request->rejection_reason), $payment);

                return back()->with('success', 'Bukti pembayaran ditolak dengan alasan penolakan yang telah dicatat.');
            }

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat memproses verifikasi pembayaran: ' . $e->getMessage());
        }
    }

    /**
     * Admin mencatat pembayaran secara langsung (Cash / Transfer fisik).
     * Status langsung DISETUJUI / TERVERIFIKASI, audit timestamps & verified_by otomatis terisi.
     */
    public function storePayment(Request $request, Registration $registration, \App\Services\ImageUploadService $imageUploadService)
    {
        $this->authorize('recordPayment', $registration);

        $invoice = $registration->invoice;
        $maxAmount = $invoice ? (float) $invoice->remaining_balance : (float) $registration->calculateOfficialTotalPrice();

        $request->validate([
            'type' => ['required', 'in:dp,pelunasan'],
            'payment_method' => ['required', 'in:cash,transfer'],
            'amount' => ['required', 'numeric', 'min:1000', 'max:' . max(1000, $maxAmount)],
            'proof_file' => ['required_if:payment_method,transfer', 'nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ], [
            'type.required' => 'Jenis pembayaran (DP / Pelunasan) wajib dipilih.',
            'type.in' => 'Jenis pembayaran tidak valid.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal harus berupa angka.',
            'amount.min' => 'Nominal minimal Rp 1.000.',
            'amount.max' => 'Nominal tidak boleh melebihi sisa tagihan (Rp ' . number_format($maxAmount, 0, ',', '.') . ').',
            'proof_file.required_if' => 'Bukti transfer wajib diunggah untuk pembayaran transfer.',
            'proof_file.mimes' => 'Format file bukti harus berupa JPG, JPEG, PNG, WEBP, atau PDF.',
            'proof_file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        DB::beginTransaction();
        try {
            // Kunci baris pendaftaran agar pencatatan bersamaan tidak membuat DP ganda.
            $registration = Registration::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            // Tolak DP baru jika sudah ada DP yang menunggu verifikasi / disetujui.
            if ($request->type === Payment::TYPE_DP && Payment::hasActiveDp($registration->id)) {
                DB::rollBack();
                return back()
                    ->with('error', 'Pembayaran DP sudah tercatat dan sedang menunggu verifikasi atau telah disetujui. DP baru tidak dapat dicatat.')
                    ->withInput();
            }

            $invoice = $registration->invoice()->lockForUpdate()->first();
            $user = $registration->user;
            $package = $registration->package;
            $jamaahName = $registration->members()->value('name') ?? $user?->name ?? 'Jamaah';
            $wasBerangkat = $registration->status === Registration::STATUS_BERANGKAT;

            // 1. Upload Bukti Fisik / Struk
            $proofPath = null;
            if ($file = $request->file('proof_file')) {
                $folder = $request->type === Payment::TYPE_DP ? 'payments/dp' : 'payments/pelunasan';
                $extension = strtolower($file->getClientOriginalExtension());
                if ($extension === 'pdf') {
                    $fileName = time() . '_' . \Illuminate\Support\Str::random(12) . '.' . $extension;
                    $proofPath = $file->storeAs($folder, $fileName, 'public');
                } else {
                    $proofPath = $imageUploadService->uploadDocument($file, $folder);
                }
            }

            // 2. Simpan Payment dengan status langsung DISETUJUI
            $payment = Payment::create([
                'registration_id' => $registration->id,
                'type' => $request->type,
                'payment_method' => $request->payment_method,
                'amount' => $request->amount,
                'proof_file' => $proofPath,
                'status' => Payment::STATUS_DISETUJUI,
                'uploaded_by' => auth()->id(),
                'verified_by' => auth()->id(),
                'verified_at' => Carbon::now(),
            ]);

            // 3. Hitung ulang total pembayaran yang disetujui
            $totalPaid = (float) $registration->payments()
                ->where('status', Payment::STATUS_DISETUJUI)
                ->sum('amount');

            // 4. Update Invoice
            if (!$invoice) {
                $totalPrice = $registration->calculateOfficialTotalPrice();
                $invoice = Invoice::create([
                    'registration_id' => $registration->id,
                    'total_price' => $totalPrice,
                    'total_paid' => $totalPaid,
                    'remaining_balance' => max(0, $totalPrice - $totalPaid),
                    'due_date' => Carbon::now()->addDays(7),
                ]);
            } else {
                $remaining = max(0, (float) $invoice->total_price - $totalPaid);
                $invoice->update([
                    'total_paid' => $totalPaid,
                    'remaining_balance' => $remaining,
                ]);
            }

            $isFullyPaid = $invoice->remaining_balance <= 0;

            // 5. Update status registrasi sesuai alur 8 Tahap Persiapan Ibadah.
            // Status BERANGKAT bersifat final: pembayaran & invoice tetap diproses,
            // tetapi status pendaftaran tidak boleh berubah.
            if ($wasBerangkat) {
                // Status pendaftaran dipertahankan.
            } elseif ($isFullyPaid) {
                $registration->update([
                    'status' => Registration::STATUS_LUNAS,
                ]);
                $bookingStatusService = app(\App\Services\BookingStatusService::class);
                $bookingStatusService->evaluateStatus($registration);
            } elseif ($payment->type === Payment::TYPE_DP) {
                $registration->update([
                    'status' => Registration::STATUS_JAMAAH,
                ]);
            } else {
                $registration->update([
                    'status' => Registration::STATUS_CICILAN_PELUNASAN,
                ]);
            }

            // 6. Generate Dokumen Excel (Kwitansi & Invoice)
            try {
                $excelDocService = app(\App\Services\ExcelDocumentService::class);
                $excelDocService->generateReceipt($payment->fresh());
                $excelDocService->generateInvoice($registration->fresh());
            } catch (\Throwable $e) {
                \Illuminate\Support\Facades\Log::error('Gagal generate dokumen Excel: ' . $e->getMessage());
            }

            // 7. Notifikasi WhatsApp ke Jamaah
            $formattedAmount = 'Rp ' . number_format((float) $payment->amount, 0, ',', '.');
            $formattedTotalPaid = 'Rp ' . number_format((float) $invoice->total_paid, 0, ',', '.');
            $formattedRemaining = 'Rp ' . number_format((float) $invoice->remaining_balance, 0, ',', '.');
            $regId = $registration->registration_number;

            if ($isFullyPaid) {
                $waMessage = "Assalamu'alaikum Wr. Wb. {$jamaahName},\n\n" .
                    "Alhamdulillah wa syukurillah, pembayaran paket {$package->name} Anda ({$regId}) sebesar {$formattedAmount} telah dicatat dan diverifikasi langsung oleh Admin kantor. Pembayaran Anda telah LUNAS SEPENUHNYA dengan total pembayaran {$formattedTotalPaid}.\n\n" .
                    "Selamat! Anda telah menyelesaikan seluruh administrasi pembayaran ibadah Umrah/Haji bersama PT. Zein Internasional.\n\n" .
                    "Tim kami akan segera menghubungi Anda untuk koordinasi bimbingan manasik dan jadwal persiapan ibadah Anda.\n\n" .
                    "Jazakumullah khairan katsiran atas kepercayaan Anda.\n" .
                    "PT. Zein Internasional";
            } elseif ($payment->type === Payment::TYPE_DP) {
                $waMessage = "Assalamu'alaikum Wr. Wb. {$jamaahName},\n\n" .
                    "Alhamdulillah, pembayaran DP Anda sebesar {$formattedAmount} untuk pendaftaran {$package->name} telah BERHASIL DICATAT & DIVERIFIKASI langsung oleh Admin PT. Zein Internasional.\n\n" .
                    "📋 Nomor Registrasi: {$regId}\n" .
                    "🕋 Status Anda: Resmi Terdaftar sebagai Jamaah\n" .
                    "💰 Sisa Tagihan Pelunasan: {$formattedRemaining}\n\n" .
                    "Kuitansi resmi dapat diunduh di dashboard Anda.\n\n" .
                    "Jazakumullah khairan katsiran.\n" .
                    "PT. Zein Internasional";
            } else {
                $waMessage = "Assalamu'alaikum Wr. Wb. {$jamaahName},\n\n" .
                    "Alhamdulillah, pembayaran cicilan pelunasan Anda sebesar {$formattedAmount} untuk paket {$package->name} ({$regId}) telah BERHASIL DICATAT & DIVERIFIKASI oleh Admin PT. Zein Internasional.\n\n" .
                    "💵 Total Terbayar: {$formattedTotalPaid}\n" .
                    "💰 Sisa Tagihan: {$formattedRemaining}\n\n" .
                    "Kuitansi resmi telah diperbarui di dashboard Anda.\n\n" .
                    "PT. Zein Internasional";
            }

            $this->sendPaymentNotification($registration, $user, $waMessage);

            DB::commit();

            AuditLog::record('offline_payment_recorded', "Pembayaran {$payment->receipt_number} sebesar Rp " . number_format((float) $payment->amount, 0, ',', '.') . " dicatat Admin dengan metode " . ($payment->payment_method === 'cash' ? 'tunai' : 'transfer') . '.', $payment);

            return back()->with('success', "Pembayaran sebesar {$formattedAmount} berhasil dicatat dan langsung terverifikasi.");

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat mencatat pembayaran: ' . $e->getMessage());
        }
    }

    private function sendPaymentNotification(Registration $registration, ?\App\Models\User $jamaah, string $message): void
    {
        $registration->loadMissing('creator');
        $recipients = collect([$jamaah?->phone, $registration->creator?->phone])
            ->filter(fn ($phone) => is_string($phone) && trim($phone) !== '')
            ->map(function (string $phone) {
                $digits = preg_replace('/\D+/', '', $phone);
                if (str_starts_with($digits, '0')) {
                    $digits = '62' . substr($digits, 1);
                } elseif (str_starts_with($digits, '8')) {
                    $digits = '62' . $digits;
                }

                return ['phone' => $phone, 'normalized' => $digits];
            })
            ->unique('normalized');

        foreach ($recipients as $recipient) {
            $this->whatsapp->sendMessage($recipient['phone'], $message);
        }
    }
}
