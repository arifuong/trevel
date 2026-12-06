<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\Invoice;
use App\Models\AuditLog;
use App\Contracts\WhatsAppNotificationInterface;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\BookingStatusService;
use App\Services\DocumentRequirementService;
use App\Services\ImageUploadService;
use App\Services\PackageQuotaService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class ManualRegistrationController extends Controller
{
    public function __construct(
        protected ImageUploadService $imageUploadService,
        protected PackageQuotaService $packageQuotaService
    ) {}

    public function create(Request $request)
    {
        $packages = Package::with(['variants' => function($q) {
            $q->where('status', 'aktif')->orderBy('sort_order')->with(['prices' => function($qp) {
                $qp->where('is_active', true)->orderBy('sort_order');
            }]);
        }])->where('status', 'aktif')->get();

        // Hitung kuota semua varian dalam satu query agregat, lalu pakai hasilnya untuk filter & tampilan.
        $this->packageQuotaService->applyToPackages($packages);

        $packages = $packages->filter(function ($pkg) {
            return $pkg->remaining_quota > 0;
        })->values();

        $packageOptions = $packages->map(function (Package $pkg) {
            return [
                'id' => $pkg->id,
                'name' => $pkg->name,
                'price' => (float) $pkg->price,
                'variants' => $pkg->variants->map(function (PackageVariant $variant) {
                    return [
                        'id' => $variant->id,
                        'name' => $variant->name,
                        'lowest_price' => $variant->lowest_price,
                        'prices' => $variant->prices->map(function ($price) {
                            return [
                                'room_type' => $price->room_type,
                                'normal_price' => (float) $price->normal_price,
                                'promo_price' => $price->promo_price !== null ? (float) $price->promo_price : null,
                            ];
                        })->values()->all(),
                    ];
                })->values()->all(),
            ];
        })->values()->all();

        $selectedPackage = null;
        if ($pkgId = $request->query('package_id')) {
            $selectedPackage = Package::where('status', 'aktif')->with(['variants' => function($q) {
                $q->where('status', 'aktif')->with(['prices' => fn($qp) => $qp->where('is_active', true)]);
            }])->find($pkgId);
        }

        $selectedVariantId = $request->query('variant_id');
        $selectedRoomType = $request->query('room_type', 'quad');
        $documentTypes = DocumentType::all()->keyBy('code');
        $agents = User::where('role', 'agen')->where('agent_status', 'approved')->where('is_active', true)->orderBy('name')->get();

        return view('admin.manual-registration.create', [
            'packages' => $packages,
            'packageOptions' => $packageOptions,
            'selectedPackage' => $selectedPackage,
            'selectedVariantId' => $selectedVariantId,
            'selectedRoomType' => $selectedRoomType,
            'documentTypes' => $documentTypes,
            'agents' => $agents,
            'manualRegistrationStoreRoute' => $request->user()->isAgen()
                ? 'agen.manual-registration.store'
                : 'admin.manual-registration.store',
        ]);
    }

    public function store(Request $request, \App\Services\RegistrationIdentityGuard $identityGuard)
    {
        $request->validate([
            'penanggung_jawab.name' => 'required|string|max:255',
            'penanggung_jawab.email' => 'required|email|max:255',
            'penanggung_jawab.phone' => 'required|string|max:20',
            
            'package_id' => 'required|exists:packages,id',
            'package_variant_id' => 'nullable|exists:package_variants,id',
            'room_type' => 'nullable|string|in:quad,triple,double',
            'registration_source' => 'nullable|in:walk_in,whatsapp,telepon',
            'agent_id' => 'nullable|exists:users,id',
            
            'members' => 'required|array|min:1',
            'members.*.name' => 'required|string|max:255',
            'members.*.nik' => 'required|string|digits:16',
            'members.*.no_kk' => 'required|string|digits:16',
            'members.*.relationship' => 'required|string',
            'members.*.ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.kk_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.passport_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.marriage_book_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
        ]);

        $membersData = $request->input('members', []);
        $memberCount = count($membersData);
        $identityGuard->assertUniqueForDeparture($membersData, (int) $request->package_id, $request->filled('package_variant_id') ? (int) $request->package_variant_id : null);
        $files = $request->file('members', []);
        $uploadedPaths = [];

        // Otorisasi: Tentukan apakah pengunggah adalah Admin (auto-valid) atau Agen (menunggu verifikasi)
        $currentUser = auth()->user();
        $isAdmin = $currentUser->isAdmin();
        $createdAccount = false;

        if ($request->filled('agent_id')) {
            $assignedAgentExists = User::where('id', $request->agent_id)
                ->where('role', 'agen')->where('agent_status', 'approved')->where('is_active', true)->exists();
            if (!$currentUser->isAdmin() || !$assignedAgentExists) {
                return back()->withInput()->withErrors(['agent_id' => 'Agen tidak valid atau Anda tidak berhak memilih agen.']);
            }
        }

        DB::beginTransaction();

        try {
            $package = Package::lockForUpdate()->where('status', 'aktif')->findOrFail($request->package_id);
            $variant = null;
            if ($request->filled('package_variant_id')) {
                $variant = PackageVariant::lockForUpdate()
                    ->where('package_id', $package->id)
                    ->where('status', 'aktif')
                    ->findOrFail($request->package_variant_id);
            }
            $identityGuard->assertUniqueForDeparture($membersData, (int) $package->id, $variant?->id);
            $roomType = $request->input('room_type', 'quad');

            // Validasi kuota memakai data terbaru dari DB di dalam transaksi/lock.
            // Jangan memakai nilai hasil precompute halaman create (bisa basi).
            if ($variant) {
                $variantRemaining = $variant->getRemainingQuota();
                if ($variant->status !== 'aktif' || $variantRemaining < $memberCount) {
                    DB::rollBack();
                    if ($variantRemaining <= 0) {
                        return back()->withInput()->with('error', 'Sub-paket yang dipilih sedang tidak aktif atau kuota kursi telah habis.');
                    }
                    return back()->withInput()->with('error', "Sisa kuota sub-paket ({$variantRemaining} kursi) tidak mencukupi untuk mendaftarkan {$memberCount} jamaah.");
                }
            }

            $packageRemaining = $package->getRemainingQuota();
            if ($package->status !== 'aktif' || $packageRemaining < $memberCount) {
                DB::rollBack();
                if ($packageRemaining <= 0) {
                    return back()->withInput()->with('error', 'Paket yang dipilih sudah Sold Out / kuota kursi telah habis.');
                }
                return back()->withInput()->with('error', "Sisa kuota paket ({$packageRemaining} kursi) tidak mencukupi untuk mendaftarkan {$memberCount} jamaah.");
            }

            // Cari atau buat akun user penanggung jawab
            $pjData = $request->input('penanggung_jawab');
            $user = User::where('email', $pjData['email'])->first();

            if ($user && !$user->isJamaah()) {
                DB::rollBack();
                return back()->withInput()->withErrors([
                    'penanggung_jawab.email' => 'Email ini sudah digunakan oleh akun non-jamaah.',
                ]);
            }
            
            if (!$user) {
                $user = User::create([
                    'name' => $pjData['name'],
                    'email' => $pjData['email'],
                    'phone' => $pjData['phone'],
                    'password' => Hash::make(Str::random(12)),
                    'role' => 'jamaah',
                ]);
                $createdAccount = true;
            }

            // Inisialisasi Pendaftaran
            $registration = Registration::create([
                'user_id' => $user->id,
                'created_by' => $currentUser->id,
                'agent_id' => $currentUser->isAgen() ? $currentUser->id : $request->input('agent_id'),
                'registration_source' => $currentUser->isAgen() || $request->filled('agent_id') ? 'agen' : $request->input('registration_source', 'walk_in'),
                'package_id' => $package->id,
                'package_variant_id' => $variant?->id,
                'room_type' => $roomType,
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
            ]);

            foreach ($membersData as $index => $member) {
                $memberFiles = $files[$index] ?? [];

                $ktpPath = null;
                if (isset($memberFiles['ktp_file'])) {
                    $ktpPath = $this->uploadRegistrationDocument($memberFiles['ktp_file'], 'documents/ktp');
                    $uploadedPaths[] = $ktpPath;
                }

                $kkPath = null;
                if (isset($memberFiles['kk_file'])) {
                    $kkPath = $this->uploadRegistrationDocument($memberFiles['kk_file'], 'documents/kk');
                    $uploadedPaths[] = $kkPath;
                }

                $passportPath = null;
                if (isset($memberFiles['passport_file'])) {
                    $passportPath = $this->uploadRegistrationDocument($memberFiles['passport_file'], 'documents/passport');
                    $uploadedPaths[] = $passportPath;
                }

                $marriagePath = null;
                if (isset($memberFiles['marriage_book_file'])) {
                    $marriagePath = $this->uploadRegistrationDocument($memberFiles['marriage_book_file'], 'documents/marriage');
                    $uploadedPaths[] = $marriagePath;
                }

                $maritalStatus = $member['marital_status'] ?? null;
                if (empty($maritalStatus)) {
                    $maritalStatus = in_array($member['relationship'] ?? '', ['suami', 'istri']) ? 'menikah' : 'belum_menikah';
                }

                // Cek status kepemilikan KTP
                $hasKtpRaw = $member['has_ktp'] ?? true;
                $hasKtp = filter_var($hasKtpRaw, FILTER_VALIDATE_BOOLEAN);

                // ATURAN BISNIS:
                // Admin: dokumen langsung valid (staf kantor tepercaya, verifikasi fisik langsung)
                // Agen: dokumen menunggu verifikasi Admin
                $docStatus = $isAdmin
                    ? RegistrationMember::DOC_STATUS_DISETUJUI
                    : RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI;

                $regMember = RegistrationMember::create([
                    'registration_id' => $registration->id,
                    'name' => $member['name'],
                    'birth_place' => $member['birth_place'] ?? null,
                    'birth_date' => $member['birth_date'] ?? null,
                    'gender' => $member['gender'] ?? null,
                    'marital_status' => $maritalStatus,
                    'nik' => $member['nik'],
                    'address' => $member['address'] ?? null,
                    'ktp_file' => $hasKtp ? $ktpPath : null,
                    'birth_certificate_file' => !$hasKtp ? $ktpPath : null,
                    'no_kk' => $member['no_kk'],
                    'kk_file' => $kkPath,
                    'no_passport' => $member['no_passport'] ?? null,
                    'passport_file' => $passportPath,
                    'marriage_book_file' => $marriagePath,
                    'relationship' => $member['relationship'],
                    'has_ktp' => $hasKtp,
                    'document_status' => $docStatus,
                    'verified_at' => $isAdmin ? now() : null,
                    'verified_by' => $isAdmin ? $currentUser->id : null,
                ]);

                // Sinkronkan berkas ke tabel jamaah_documents
                if ($isAdmin) {
                    $this->createAutoValidDocuments(
                        member: $regMember,
                        ktpPath: $ktpPath,
                        kkPath: $kkPath,
                        passportPath: $passportPath,
                        marriagePath: $marriagePath,
                        hasKtp: $hasKtp,
                        adminId: $currentUser->id
                    );

                    // Catat riwayat audit verifikasi otomatis
                    DocumentVerificationHistory::create([
                        'registration_member_id' => $regMember->id,
                        'status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                        'reason' => "Pendaftaran manual oleh Admin {$currentUser->name} — dokumen terverifikasi otomatis.",
                        'action_by' => $currentUser->id,
                        'created_at' => now(),
                    ]);
                } else {
                    $this->createPendingDocuments(
                        member: $regMember,
                        ktpPath: $ktpPath,
                        kkPath: $kkPath,
                        passportPath: $passportPath,
                        marriagePath: $marriagePath,
                        hasKtp: $hasKtp
                    );

                    // Catat riwayat audit pengajuan dokumen agen
                    DocumentVerificationHistory::create([
                        'registration_member_id' => $regMember->id,
                        'status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                        'reason' => "Pendaftaran manual oleh Agen {$currentUser->name} — menunggu verifikasi dokumen.",
                        'action_by' => $currentUser->id,
                        'created_at' => now(),
                    ]);
                }
            }

            // Jika Admin, evaluasi dan majukan status booking ke menunggu_pembayaran_dp
            // karena seluruh dokumen telah valid (konsisten dengan auto-valid pembayaran Admin)
            if ($isAdmin) {
                $bookingStatusService = app(BookingStatusService::class);
                $bookingStatusService->evaluateStatus($registration);
                $registration->refresh();

                // Pastikan status berpindah ke menunggu_pembayaran_dp
                if ($registration->status === Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN) {
                    $registration->update([
                        'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                    ]);
                }
            }

            $totalPrice = $registration->calculateOfficialTotalPrice();
            $dpDueDate = Carbon::now()->addDays(7);

            Invoice::create([
                'registration_id' => $registration->id,
                'total_price' => $totalPrice,
                'total_paid' => 0,
                'remaining_balance' => $totalPrice,
                'due_date' => $dpDueDate,
            ]);

            app(\App\Services\AgentCommissionService::class)->createEstimate($registration->fresh());

            DB::commit();

            AuditLog::record('registration_created', "Pendaftaran {$registration->registration_number} dibuat melalui " . $registration->registration_source . '.', $registration);

            if ($createdAccount && $user->phone) {
                try {
                    $token = \Illuminate\Support\Facades\Password::createToken($user);
                    $passwordUrl = route('password.reset', ['token' => $token, 'email' => $user->email]);
                    app(WhatsAppNotificationInterface::class)->sendMessage(
                        $user->phone,
                        "Assalamu'alaikum {$user->name}, akun jamaah Anda untuk pendaftaran {$registration->registration_number} sudah dibuat. Buat password untuk memantau status pendaftaran melalui tautan aman berikut (berlaku sesuai masa reset password): {$passwordUrl}"
                    );
                } catch (\Throwable $notificationError) {
                    \Illuminate\Support\Facades\Log::warning('Gagal menyiapkan tautan akses jamaah via WhatsApp.', [
                        'registration_id' => $registration->id,
                        'error' => $notificationError->getMessage(),
                    ]);
                }
            }

            if ($currentUser->isAgen()) {
                return redirect()->route('agen.bookings.show', $registration)
                    ->with('success', 'Pendaftaran manual berhasil dibuat. Berkas sedang menunggu verifikasi Admin.');
            }

            return redirect()->route('admin.registrations.show', $registration)
                ->with('success', 'Pendaftaran manual berhasil dibuat. Dokumen telah terverifikasi otomatis.');

        } catch (\Exception $e) {
            DB::rollBack();

            foreach ($uploadedPaths as $path) {
                $this->imageUploadService->deleteFile($path);
            }

            return back()->withInput()->with('error', 'Terjadi kendala saat menyimpan pendaftaran: ' . $e->getMessage());
        }
    }

    /**
     * Buat record JamaahDocument dengan status 'valid' untuk dokumen yang diupload Admin.
     * Memastikan DocumentRequirementService::isStageOneComplete() mengenali dokumen sebagai valid.
     */
    protected function createAutoValidDocuments(
        RegistrationMember $member,
        ?string $ktpPath,
        ?string $kkPath,
        ?string $passportPath,
        ?string $marriagePath,
        bool $hasKtp,
        int $adminId
    ): void {
        $docTypeMap = [
            ($hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR) => $ktpPath,
            DocumentType::CODE_KK => $kkPath,
            DocumentType::CODE_PASPOR => $passportPath,
            DocumentType::CODE_BUKU_NIKAH => $marriagePath,
        ];

        foreach ($docTypeMap as $code => $filePath) {
            if (empty($filePath)) {
                continue;
            }

            $docType = DocumentType::where('code', $code)->first();
            if (!$docType) {
                continue;
            }

            JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $member->id,
                    'document_type_id' => $docType->id,
                ],
                [
                    'file_path' => $filePath,
                    'status' => JamaahDocument::STATUS_VALID,
                    'rejection_reason' => null,
                    'verified_by' => $adminId,
                    'verified_at' => now(),
                ]
            );
        }
    }

    /**
     * Buat record JamaahDocument dengan status 'menunggu_verifikasi' untuk dokumen yang diupload Agen.
     */
    protected function createPendingDocuments(
        RegistrationMember $member,
        ?string $ktpPath,
        ?string $kkPath,
        ?string $passportPath,
        ?string $marriagePath,
        bool $hasKtp
    ): void {
        $docTypeMap = [
            ($hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR) => $ktpPath,
            DocumentType::CODE_KK => $kkPath,
            DocumentType::CODE_PASPOR => $passportPath,
            DocumentType::CODE_BUKU_NIKAH => $marriagePath,
        ];

        foreach ($docTypeMap as $code => $filePath) {
            if (empty($filePath)) {
                continue;
            }

            $docType = DocumentType::where('code', $code)->first();
            if (!$docType) {
                continue;
            }

            JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $member->id,
                    'document_type_id' => $docType->id,
                ],
                [
                    'file_path' => $filePath,
                    'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
                    'rejection_reason' => null,
                    'verified_by' => null,
                    'verified_at' => null,
                ]
            );
        }
    }

    protected function uploadRegistrationDocument(\Illuminate\Http\UploadedFile $file, string $directory, bool $isPhoto = false): string
    {
        $extension = strtolower($file->getClientOriginalExtension());
        if ($extension === 'pdf') {
            $fileName = time() . '_' . \Illuminate\Support\Str::random(12) . '.' . $extension;
            return $file->storeAs($directory, $fileName, 'public');
        }

        if ($isPhoto) {
            return $this->imageUploadService->uploadPhoto($file, $directory);
        }

        return $this->imageUploadService->uploadDocument($file, $directory);
    }
}
