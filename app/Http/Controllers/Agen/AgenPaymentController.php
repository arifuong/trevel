<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Registration;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AgenPaymentController extends Controller
{
    /**
     * Tampilkan formulir unggah bukti pembayaran oleh Agen.
     */
    public function create(Registration $registration)
    {
        $this->authorize('recordPayment', $registration);

        $registration->load(['user', 'package', 'packageVariant', 'members', 'invoice', 'payments']);

        $invoice = $registration->invoice;
        $totalPrice = $invoice ? (float) $invoice->total_price : (float) $registration->calculateOfficialTotalPrice();
        $totalPaid = $invoice ? (float) $invoice->total_paid : (float) $registration->payments()->where('status', Payment::STATUS_DISETUJUI)->sum('amount');
        $remainingBalance = max(0, $totalPrice - $totalPaid);

        // Rekomendasi nominal DP jika belum bayar DP
        $hasApprovedDp = $registration->payments()
            ->where('type', Payment::TYPE_DP)
            ->where('status', Payment::STATUS_DISETUJUI)
            ->exists();

        $recommendedDp = min($registration->calculateDpAmount(), (int) $remainingBalance);

        return view('agen.bookings.payment', compact(
            'registration',
            'invoice',
            'totalPrice',
            'totalPaid',
            'remainingBalance',
            'hasApprovedDp',
            'recommendedDp'
        ));
    }

    /**
     * Simpan bukti pembayaran yang diunggah oleh Agen.
     * Status SELALU MENUNGGU_VERIFIKASI, verified_by & verified_at bernilai NULL.
     */
    public function store(Request $request, Registration $registration, ImageUploadService $imageUploadService)
    {
        $this->authorize('recordPayment', $registration);

        $invoice = $registration->invoice;
        $maxAmount = $invoice ? (float) $invoice->remaining_balance : (float) $registration->calculateOfficialTotalPrice();

        $request->validate([
            'type' => ['required', 'in:dp,pelunasan'],
            'amount' => ['required', 'numeric', 'min:1000', 'max:' . max(1000, $maxAmount)],
            'proof_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:10240'],
        ], [
            'type.required' => 'Jenis pembayaran (DP / Pelunasan) wajib dipilih.',
            'type.in' => 'Jenis pembayaran tidak valid.',
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.numeric' => 'Nominal pembayaran harus berupa angka.',
            'amount.min' => 'Nominal minimal Rp 1.000.',
            'amount.max' => 'Nominal tidak boleh melebihi sisa tagihan (Rp ' . number_format($maxAmount, 0, ',', '.') . ').',
            'proof_file.required' => 'Bukti transfer pembayaran wajib diunggah.',
            'proof_file.mimes' => 'Format file bukti harus berupa JPG, JPEG, PNG, WEBP, atau PDF.',
            'proof_file.max' => 'Ukuran file maksimal 10 MB.',
        ]);

        DB::beginTransaction();
        try {
            // 1. Upload & Kompresi file bukti pembayaran
            $folder = $request->type === Payment::TYPE_DP ? 'payments/dp' : 'payments/pelunasan';
            $proofPath = $imageUploadService->uploadDocument($request->file('proof_file'), $folder);

            // 2. Simpan Payment dengan status Menunggu Verifikasi
            Payment::create([
                'registration_id' => $registration->id,
                'type' => $request->type,
                'amount' => $request->amount,
                'proof_file' => $proofPath,
                'status' => Payment::STATUS_MENUNGGU_VERIFIKASI,
                'uploaded_by' => auth()->id(),
                'verified_by' => null,
                'verified_at' => null,
            ]);

            // 3. Jika DP diunggah dan status masih menunggu_pembayaran_dp, perbarui status booking
            if ($request->type === Payment::TYPE_DP && $registration->status === Registration::STATUS_MENUNGGU_PEMBAYARAN_DP) {
                $registration->update([
                    'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
                ]);
            }

            DB::commit();

            return redirect()->route('agen.bookings.show', $registration)
                ->with('success', 'Bukti pembayaran sebesar Rp ' . number_format($request->amount, 0, ',', '.') . ' berhasil diunggah! Status pembayaran menunggu verifikasi oleh Admin.');

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat mengunggah bukti pembayaran: ' . $e->getMessage())->withInput();
        }
    }
}
