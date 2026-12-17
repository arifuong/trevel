<?php

namespace App\Http\Controllers;

use App\Helpers\TerbilangHelper;
use App\Models\JamaahDocument;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Services\RegistrationFormPdfService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Tampilkan dan cetak Invoice resmi tagihan pendaftaran (Tampilan Web / Print).
     * TIDAK MENYIMPAN file fisik ke disk pada saat halaman dibuka.
     */
    public function invoice(Request $request, Registration $registration)
    {
        $this->authorize('view', $registration);

        $registration->load([
            'user',
            'package',
            'packageVariant',
            'members',
            'invoice',
            'payments' => function ($q) {
                $q->where('status', Payment::STATUS_DISETUJUI)->orderBy('verified_at', 'asc');
            },
        ]);

        $invoice = $registration->invoice;

        if (!$invoice) {
            $memberCount = max(1, $registration->members->count());
            $packagePrice = (float) ($registration->package?->price ?? 0);
            $totalPrice = $packagePrice * $memberCount;

            $invoice = $registration->invoice()->create([
                'total_price' => $totalPrice,
                'total_paid' => 0,
                'remaining_balance' => $totalPrice,
                'due_date' => now()->addDays(7),
            ]);
            $registration->setRelation('invoice', $invoice);
        }

        $terbilangTotal = TerbilangHelper::terbilang($invoice->total_price);
        $terbilangRemaining = TerbilangHelper::terbilang($invoice->remaining_balance);
        $terbilangPaid = TerbilangHelper::terbilang($invoice->total_paid);

        return view('documents.invoice', [
            'registration' => $registration,
            'invoice' => $invoice,
            'user' => $registration->user,
            'jamaahName' => $registration->jamaah_name_for_documents,
            'package' => $registration->package,
            'members' => $registration->members,
            'verifiedPayments' => $registration->payments,
            'terbilangTotal' => $terbilangTotal,
            'terbilangRemaining' => $terbilangRemaining,
            'terbilangPaid' => $terbilangPaid,
            'autoPrint' => $request->boolean('print'),
        ]);
    }

    /**
     * Unduh atau stream PDF Invoice resmi secara ON-THE-FLY LANGSUNG DI MEMORI.
     * Tidak menyimpan file fisik ke storage server (zero disk storage footprint).
     */
    public function downloadInvoicePdf(Request $request, Registration $registration)
    {
        $this->authorize('view', $registration);

        $registration->load([
            'user',
            'package',
            'packageVariant',
            'members',
            'invoice',
            'payments' => function ($q) {
                $q->where('status', Payment::STATUS_DISETUJUI)->orderBy('verified_at', 'asc');
            },
        ]);

        $invoice = $registration->invoice;

        if (!$invoice) {
            $memberCount = max(1, $registration->members->count());
            $packagePrice = (float) ($registration->package?->price ?? 0);
            $totalPrice = $packagePrice * $memberCount;

            $invoice = $registration->invoice()->create([
                'total_price' => $totalPrice,
                'total_paid' => 0,
                'remaining_balance' => $totalPrice,
                'due_date' => now()->addDays(7),
            ]);
            $registration->setRelation('invoice', $invoice);
        }

        $terbilangTotal = TerbilangHelper::terbilang($invoice->total_price);
        $terbilangRemaining = TerbilangHelper::terbilang($invoice->remaining_balance);
        $terbilangPaid = TerbilangHelper::terbilang($invoice->total_paid);

        // Generate PDF langsung di memori tanpa pemanggilan ->save() ke disk
        $pdf = Pdf::loadView('documents.pdf.invoice', [
            'registration' => $registration,
            'invoice' => $invoice,
            'user' => $registration->user,
            'jamaahName' => $registration->jamaah_name_for_documents,
            'package' => $registration->package,
            'members' => $registration->members,
            'verifiedPayments' => $registration->payments,
            'terbilangTotal' => $terbilangTotal,
            'terbilangRemaining' => $terbilangRemaining,
            'terbilangPaid' => $terbilangPaid,
        ])->setPaper('A4', 'portrait');

        $cleanNumber = str_replace(['/', '\\', ' '], '-', $invoice->invoice_number);
        $filename = "Invoice-{$cleanNumber}.pdf";

        // Dukungan stream di browser (jika query ?stream=1) atau download otomatis
        if ($request->boolean('stream')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Tampilkan Kwitansi resmi pembayaran (Tampilan Web / Print).
     * Hanya berlaku untuk pembayaran yang sudah disetujui (verified).
     */
    public function receipt(Request $request, Payment $payment)
    {
        $registration = $payment->registration;
        if (!$registration) {
            abort(404, 'Data pendaftaran tidak ditemukan.');
        }

        $this->authorize('view', $registration);

        // Kwitansi hanya sah untuk pembayaran yang sudah disetujui
        if ($payment->status !== Payment::STATUS_DISETUJUI) {
            return back()->with('error', 'Kwitansi pembayaran resmi hanya dapat dicetak untuk pembayaran yang telah diverifikasi dan disetujui oleh Admin.');
        }

        $payment->load([
            'registration.user',
            'registration.members',
            'registration.package',
            'registration.packageVariant',
            'registration.invoice',
            'verifiedBy',
        ]);

        $terbilang = TerbilangHelper::terbilang($payment->amount);

        return view('documents.receipt', [
            'payment' => $payment,
            'registration' => $registration,
            'user' => $registration->user,
            'jamaahName' => $registration->jamaah_name_for_documents,
            'package' => $registration->package,
            'invoice' => $registration->invoice,
            'terbilang' => $terbilang,
        ]);
    }

    /**
     * Unduh atau stream PDF Kwitansi resmi secara ON-THE-FLY LANGSUNG DI MEMORI.
     * Tidak menyimpan file fisik ke storage server (zero disk storage footprint).
     */
    public function downloadReceiptPdf(Request $request, Payment $payment)
    {
        $registration = $payment->registration;
        if (!$registration) {
            abort(404, 'Data pendaftaran tidak ditemukan.');
        }

        $this->authorize('view', $registration);

        if ($payment->status !== Payment::STATUS_DISETUJUI) {
            return back()->with('error', 'Kwitansi resmi hanya dapat diunduh untuk pembayaran yang telah disetujui Admin.');
        }

        $payment->load([
            'registration.user',
            'registration.members',
            'registration.package',
            'registration.packageVariant',
            'registration.invoice',
            'verifiedBy',
        ]);

        $terbilang = TerbilangHelper::terbilang($payment->amount);

        // Generate PDF langsung di memori tanpa pemanggilan ->save() ke disk
        $pdf = Pdf::loadView('documents.pdf.receipt', [
            'payment' => $payment,
            'registration' => $registration,
            'user' => $registration->user,
            'jamaahName' => $registration->jamaah_name_for_documents,
            'package' => $registration->package,
            'invoice' => $registration->invoice,
            'terbilang' => $terbilang,
        ])->setPaper('A4', 'portrait');

        $cleanNumber = str_replace(['/', '\\', ' '], '-', $payment->receipt_number);
        $filename = "Kwitansi-{$cleanNumber}.pdf";

        if ($request->boolean('stream')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Tampilkan halaman preview Formulir Pendaftaran Umrah ZEINTOUR
     * (seperti preview invoice, tidak langsung mengunduh).
     */
    public function registrationFormPreview(Registration $registration, RegistrationMember $member)
    {
        $this->authorize('view', $registration);

        if ((int) $member->registration_id !== (int) $registration->id) {
            abort(404, 'Peserta tidak ditemukan pada pendaftaran ini.');
        }

        $registration->loadMissing(['user', 'package', 'members']);

        return view('documents.registration-form', [
            'registration' => $registration,
            'member' => $member,
            'streamUrl' => route('documents.registration-form.pdf', [
                'registration' => $registration,
                'member' => $member,
                'stream' => 1,
            ]),
            'downloadUrl' => route('documents.registration-form.pdf', [
                'registration' => $registration,
                'member' => $member,
            ]),
        ]);
    }

    /**
     * Unduh atau stream PDF Formulir Pendaftaran Umrah ZEINTOUR
     * yang sudah terisi data peserta terpilih (template asli sebagai latar).
     */
    public function downloadRegistrationFormPdf(
        Request $request,
        Registration $registration,
        RegistrationMember $member,
        RegistrationFormPdfService $formService
    ) {
        $this->authorize('view', $registration);

        if ((int) $member->registration_id !== (int) $registration->id) {
            abort(404, 'Peserta tidak ditemukan pada pendaftaran ini.');
        }

        $registration->loadMissing([
            'user',
            'package',
            'packageVariant',
            'members',
            'agent',
            'creator',
        ]);

        $elements = $formService->buildElements($registration, $member);

        $backgroundSrc = 'data:image/jpeg;base64,' . base64_encode(
            file_get_contents(public_path('images/form-pendaftaran-umrah-zein.jpg'))
        );
        $checkSrc = 'data:image/png;base64,' . base64_encode(
            file_get_contents(public_path('images/form-check.png'))
        );

        $pdf = Pdf::loadView('documents.pdf.registration-form', [
            'registration' => $registration,
            'member' => $member,
            'elements' => $elements,
            'backgroundSrc' => $backgroundSrc,
            'checkSrc' => $checkSrc,
        ])->setPaper([0, 0, 595.2756, 935.4331], 'portrait');

        $safeName = trim(preg_replace('/[^A-Za-z0-9]+/', '-', (string) $member->name), '-') ?: 'Peserta';
        $filename = "Formulir-Pendaftaran-Umrah-{$safeName}.pdf";

        if ($request->boolean('stream')) {
            return $pdf->stream($filename);
        }

        return $pdf->download($filename);
    }

    /**
     * Unduh file Excel Invoice resmi (fallback / opsi spreadsheet).
     * Jika format=pdf, otomatis dialihkan ke downloadInvoicePdf.
     * Menggunakan deleteFileAfterSend(true) agar file sementara tidak tertinggal di server.
     */
    public function downloadInvoice(Request $request, Registration $registration, \App\Services\ExcelDocumentService $excelService)
    {
        if ($request->query('format') === 'pdf' || $request->query('type') === 'pdf') {
            return $this->downloadInvoicePdf($request, $registration);
        }

        $this->authorize('view', $registration);

        $filePath = $excelService->getOrGenerateInvoicePath($registration);

        return response()->download($filePath, basename($filePath), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Unduh file Excel Kwitansi resmi (fallback / opsi spreadsheet).
     * Jika format=pdf, otomatis dialihkan ke downloadReceiptPdf.
     * Menggunakan deleteFileAfterSend(true) agar file sementara tidak tertinggal di server.
     */
    public function downloadReceipt(Request $request, Payment $payment, \App\Services\ExcelDocumentService $excelService)
    {
        if ($request->query('format') === 'pdf' || $request->query('type') === 'pdf') {
            return $this->downloadReceiptPdf($request, $payment);
        }

        $registration = $payment->registration;
        if (!$registration) {
            abort(404, 'Data pendaftaran tidak ditemukan.');
        }

        $this->authorize('view', $registration);

        if ($payment->status !== Payment::STATUS_DISETUJUI) {
            return back()->with('error', 'Kwitansi resmi hanya dapat diunduh untuk pembayaran yang telah disetujui Admin.');
        }

        $filePath = $excelService->getOrGenerateReceiptPath($payment);

        return response()->download($filePath, basename($filePath), [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }

    /**
     * Layani pratinjau inline atau unduhan berkas JamaahDocument secara aman.
     */
    public function viewJamaahDocument(Request $request, JamaahDocument $document)
    {
        $member = $document->member;
        $registration = $member?->registration;

        if (!$registration) {
            abort(404, 'Data pendaftaran tidak ditemukan.');
        }

        // Otorisasi RBAC via RegistrationPolicy::view (Admin, Agen pembuat, atau Jamaah pemilik)
        $this->authorize('view', $registration);

        $filePath = $document->file_path;
        if (!$filePath) {
            abort(404, 'Berkas dokumen belum diunggah.');
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $docName = $document->documentType?->name ?? 'Dokumen';
        $memberName = $member?->name ?? 'Jamaah';
        $cleanDocName = preg_replace('/[^A-Za-z0-9_\-]/', '_', "{$docName}_{$memberName}");
        $filename = "{$cleanDocName}.{$extension}";

        return $this->serveProtectedFile(
            filePath: $filePath,
            filename: $filename,
            isDownload: $request->boolean('download'),
            isPdf: ($extension === 'pdf' || $document->is_pdf)
        );
    }

    /**
     * Layani pratinjau inline atau unduhan berkas kolom legacy RegistrationMember secara aman.
     */
    public function viewMemberDocument(Request $request, RegistrationMember $member, string $type)
    {
        $registration = $member->registration;

        if (!$registration) {
            abort(404, 'Data pendaftaran tidak ditemukan.');
        }

        // Otorisasi RBAC via RegistrationPolicy::view (Admin, Agen pembuat, atau Jamaah pemilik)
        $this->authorize('view', $registration);

        $validTypes = [
            'ktp_file' => 'KTP',
            'kk_file' => 'Kartu_Keluarga',
            'passport_file' => 'Paspor',
            'marriage_book_file' => 'Buku_Nikah',
            'birth_certificate_file' => 'Akta_Kelahiran',
        ];

        if (!array_key_exists($type, $validTypes)) {
            abort(404, 'Jenis dokumen tidak valid.');
        }

        $filePath = $member->{$type};
        if (!$filePath) {
            abort(404, 'Berkas dokumen belum diunggah.');
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $docName = $validTypes[$type];
        $cleanMemberName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $member->name);
        $filename = "{$docName}_{$cleanMemberName}.{$extension}";

        return $this->serveProtectedFile(
            filePath: $filePath,
            filename: $filename,
            isDownload: $request->boolean('download'),
            isPdf: ($extension === 'pdf')
        );
    }

    /**
     * Helper penyajian berkas dengan Content-Type & Content-Disposition yang tepat.
     * Menjamin file PDF disajikan sebagai inline preview di browser tanpa memicu auto-download,
     * serta mendukung Cloudflare R2 / S3 signed temporary URLs.
     */
    protected function serveProtectedFile(string $filePath, string $filename, bool $isDownload = false, bool $isPdf = false)
    {
        $disk = Storage::disk('public');

        if (!$disk->exists($filePath)) {
            $defaultDisk = Storage::disk(config('filesystems.default'));
            if ($defaultDisk->exists($filePath)) {
                $disk = $defaultDisk;
            } else {
                abort(404, 'Berkas fisik dokumen tidak ditemukan di server.');
            }
        }

        $extension = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        $mimeType = match (true) {
            $isPdf || $extension === 'pdf' => 'application/pdf',
            in_array($extension, ['jpg', 'jpeg']) => 'image/jpeg',
            $extension === 'png' => 'image/png',
            $extension === 'webp' => 'image/webp',
            default => $disk->mimeType($filePath) ?: 'application/octet-stream',
        };

        $disposition = $isDownload ? 'attachment' : 'inline';

        // Cloud Object Storage (R2 / S3) Compatibility:
        if (config('filesystems.default') === 's3') {
            try {
                $url = $disk->temporaryUrl(
                    $filePath,
                    now()->addMinutes(30),
                    [
                        'ResponseContentType' => $mimeType,
                        'ResponseContentDisposition' => "{$disposition}; filename=\"{$filename}\"",
                    ]
                );
                return redirect()->away($url);
            } catch (\Throwable $e) {
                // Fallback ke streaming server
            }
        }

        // Response lokal / server proxy dengan header eksplisit
        return $disk->response($filePath, $filename, [
            'Content-Type' => $mimeType,
            'Content-Disposition' => "{$disposition}; filename=\"{$filename}\"",
            'Cache-Control' => 'private, no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
        ], $disposition);
    }
}
