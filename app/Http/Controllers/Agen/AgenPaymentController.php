<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Registration;
use App\Services\ImageUploadService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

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

        // DP dianggap sudah ada jika berstatus menunggu verifikasi atau disetujui.
        // Opsi DP disembunyikan agar tidak terjadi pencatatan DP ganda.
        $hasActiveDp = Payment::hasActiveDp($registration->id);

        $recommendedDp = min($registration->calculateDpAmount(), (int) $remainingBalance);

        return view('agen.bookings.payment', compact(
            'registration',
            'invoice',
            'totalPrice',
            'totalPaid',
            'remainingBalance',
            'hasActiveDp',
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
            // Kunci baris pendaftaran agar permintaan bersamaan tidak membuat DP ganda.
            $registration = Registration::whereKey($registration->id)
                ->lockForUpdate()
                ->firstOrFail();

            // 1. Tolak DP baru jika sudah ada DP yang menunggu verifikasi / disetujui.
            if ($request->type === Payment::TYPE_DP && Payment::hasActiveDp($registration->id)) {
                DB::rollBack();
                return back()
                    ->with('error', 'Pembayaran DP sudah tercatat dan sedang menunggu verifikasi atau telah disetujui. DP baru tidak dapat dicatat.')
                    ->withInput();
            }

            // 2. Upload & Kompresi file bukti pembayaran (PDF disimpan apa adanya)
            $folder = $request->type === Payment::TYPE_DP ? 'payments/dp' : 'payments/pelunasan';
            $proofFile = $request->file('proof_file');
            if (strtolower($proofFile->getClientOriginalExtension()) === 'pdf') {
                $proofPath = $proofFile->storeAs(
                    $folder,
                    time() . '_' . Str::random(12) . '.pdf',
                    'public'
                );
            } else {
                $proofPath = $imageUploadService->uploadDocument($proofFile, $folder);
            }

            // 3. Simpan Payment dengan status Menunggu Verifikasi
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

            // 4. Jika DP diunggah dan status masih menunggu_pembayaran_dp, perbarui status booking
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
