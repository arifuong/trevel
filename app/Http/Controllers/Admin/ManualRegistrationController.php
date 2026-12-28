<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\Invoice;
use App\Models\AuditLog;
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
use App\Services\AgentProfileReadiness;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ManualRegistrationController extends Controller
{
    public function __construct(
        protected ImageUploadService $imageUploadService,
        protected PackageQuotaService $packageQuotaService
    ) {}

    public function create(Request $request, AgentProfileReadiness $agentProfileReadiness)
    {
        if ($redirectMessage = $this->agentProfileRedirectMessage($request->user(), $agentProfileReadiness)) {
            return redirect()->route('agen.account-settings.index')
                ->with('error', $redirectMessage);
        }

        $packages = Package::with([
            'includes',
            'excludes',
            'variants' => function($q) {
            $q->where('status', 'aktif')->orderBy('sort_order')->with([
                'prices' => fn($qp) => $qp->where('is_active', true)->orderBy('sort_order'),
                'airlines',
                'hotelMakkah',
                'hotelMadinah',
            ]);
        }])->where('status', 'aktif')->get();

        // Hitung kuota semua varian dalam satu query agregat, lalu pakai hasilnya untuk filter & tampilan.
        $this->packageQuotaService->applyToPackages($packages);

        $packages = $packages->filter(function ($pkg) {
            return $pkg->remaining_quota > 0;
        })->values();

        // Data paket untuk Alpine (sama persis dengan portal Jamaah).
        $packagesData = $packages->map(function ($pkg) {
            $data = $pkg->toArray();
            $data['includes_list'] = $pkg->includes->pluck('item')->values()->all();
            $data['excludes_list'] = $pkg->excludes->pluck('item')->values()->all();
            return $data;
        })->values();

        $selectedPackage = null;
        if ($pkgId = $request->query('package_id')) {
            $selectedPackage = Package::where('status', 'aktif')->with(['variants' => function($q) {
                $q->where('status', 'aktif')->with(['prices' => fn($qp) => $qp->where('is_active', true)]);
            }])->find($pkgId);
        } elseif ($slug = $request->query('package')) {
            $selectedPackage = Package::where('status', 'aktif')->with(['variants' => function($q) {
                $q->where('status', 'aktif')->with(['prices' => fn($qp) => $qp->where('is_active', true)]);
            }])->where('slug', $slug)->first();
        }

        $selectedVariantId = $request->query('variant_id');
        $selectedRoomType = $request->query('room_type', 'quad');
        $documentTypes = DocumentType::all()->keyBy('code');
        return view('admin.manual-registration.create', [
            'packages' => $packages,
            'packagesData' => $packagesData,
            'selectedPackage' => $selectedPackage,
            'selectedVariantId' => $selectedVariantId,
            'selectedRoomType' => $selectedRoomType,
            'documentTypes' => $documentTypes,
            'referralCode' => $request->user()->isAgen() ? (string) ($request->user()->agent_code ?? '') : '',
            'manualRegistrationStoreRoute' => $request->user()->isAgen()
                ? 'agen.manual-registration.store'
                : 'admin.manual-registration.store',
        ]);
    }

    /**
     * Tampilkan detail paket di dalam portal Admin / Super Admin / Agen.
     */
    public function showPackageDetail(string $slug)
    {
        $packageModel = Package::where('slug', $slug)
            ->where('status', 'aktif')
            ->with([
                'includes',
                'excludes',
                'variants' => function ($q) {
                    $q->where('status', 'aktif')->orderBy('sort_order')->with([
                        'prices' => fn($qp) => $qp->where('is_active', true)->orderBy('sort_order'),
                        'airlines',
                        'hotelMakkah',
                        'hotelMadinah',
                    ]);
                },
            ])
            ->firstOrFail();

        $this->packageQuotaService->applyToPackages(collect([$packageModel]));

        $backRoute = auth()->user()->isAgen()
            ? route('agen.manual-registration.create')
            : route('admin.manual-registration.create');

        return view('shared.package-detail', [
            'packageModel' => $packageModel,
            'layoutComponent' => 'layouts.admin',
            'backRoute' => $backRoute,
        ]);
    }

    public function store(
        Request $request,
        \App\Services\RegistrationIdentityGuard $identityGuard,
        AgentProfileReadiness $agentProfileReadiness
    )
    {
        if ($redirectMessage = $this->agentProfileRedirectMessage($request->user(), $agentProfileReadiness)) {
            return redirect()->route('agen.account-settings.index')
                ->with('error', $redirectMessage);
        }

        $registrationCreatedAt = now();
        $contactEmailRules = $request->user()->isAdmin() ? [] : ['required_without:penanggung_jawab.phone'];
        $contactPhoneRules = $request->user()->isAdmin() ? [] : ['required_without:penanggung_jawab.email'];

        $request->validate([
            'penanggung_jawab.email' => [...$contactEmailRules, 'nullable', 'email', 'max:255'],
            'penanggung_jawab.phone' => [...$contactPhoneRules, 'nullable', 'string', 'max:32'],
            
            'package_id' => 'required|exists:packages,id',
            'package_variant_id' => 'nullable|exists:package_variants,id',
            'room_type' => 'nullable|string|in:quad,triple,double',
            ...($request->user()->isAdmin() ? [
                'registration_source' => 'required|in:walk_in,whatsapp,telepon',
            ] : []),
            'referral_code' => [
                'nullable',
                'string',
                'max:50',
                function ($attribute, $value, $fail) use ($request) {
                    // Pendaftaran agen selalu diatribusikan ke agen yang sedang login.
                    if ($request->user()->isAgen()) {
                        return;
                    }
                    $normalized = strtoupper(trim((string) $value));
                    if ($normalized === '') {
                        return;
                    }
                    $exists = User::where('role', 'agen')
                        ->where('agent_code', $normalized)
                        ->where('agent_status', 'approved')
                        ->where('is_active', true)
                        ->exists();
                    if (!$exists) {
                        $fail('Kode referral agen tidak valid atau sudah tidak aktif.');
                    }
                },
            ],
            
            'members' => 'required|array|size:1',
            'members.*.name' => 'required|string|max:255',
            'members.*.nik' => 'required|string|digits:16',
            'members.*.no_kk' => 'required|string|digits:16',
            'members.*.birth_date' => ['required', 'date_format:Y-m-d', 'before_or_equal:' . $registrationCreatedAt->toDateString()],
            'members.*.ktp_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.selected_replacement' => 'nullable|string|in:AKTA_LAHIR,IJAZAH',
            'members.*.kk_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.passport_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.marriage_book_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.birth_certificate_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.ijazah_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.pas_foto_file' => 'nullable|file|mimes:jpg,jpeg,png,webp|max:10240',
            'members.*.visa_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.vaccine_file' => 'nullable|file|mimes:jpg,jpeg,png,webp,pdf|max:10240',
            'members.*.last_education' => 'nullable|string|in:' . implode(',', array_keys(RegistrationMember::LAST_EDUCATION_OPTIONS)),
            'members.*.occupation' => 'nullable|string|max:100',
            'members.*.occupation_other' => 'nullable|string|max:100',
            'members.*.medical_conditions' => 'nullable|array',
            'members.*.medical_conditions.*' => 'nullable|string|in:' . implode(',', array_keys(RegistrationMember::MEDICAL_CONDITION_OPTIONS)),
            'members.*.covid_vaccine_dose' => 'nullable|string|in:' . implode(',', array_keys(RegistrationMember::COVID_VACCINE_DOSE_OPTIONS)),
            'agreement' => 'sometimes|accepted',
        ], [
            'penanggung_jawab.email.required_without' => 'Agen wajib mengisi email atau nomor WhatsApp jamaah.',
            'penanggung_jawab.email.email' => 'Format email akun jamaah tidak valid.',
            'penanggung_jawab.email.max' => 'Email akun jamaah terlalu panjang.',
            'penanggung_jawab.phone.required_without' => 'Agen wajib mengisi email atau nomor WhatsApp jamaah.',
            'penanggung_jawab.phone.max' => 'No. WhatsApp akun jamaah terlalu panjang.',
            'referral_code.max' => 'Kode referral agen maksimal 50 karakter.',
            'package_id.required' => 'Paket wajib dipilih.',
            'package_id.exists' => 'Paket yang dipilih tidak ditemukan.',
            'members.required' => 'Data satu jamaah wajib diisi.',
            'members.size' => 'Satu pendaftaran hanya dapat berisi satu jamaah.',
            'members.*.name.required' => 'Nama lengkap jamaah wajib diisi.',
            'members.*.nik.required' => 'NIK jamaah wajib diisi.',
            'members.*.nik.digits' => 'NIK harus tepat 16 digit angka.',
            'members.*.no_kk.required' => 'No. KK jamaah wajib diisi.',
            'members.*.no_kk.digits' => 'No. KK harus tepat 16 digit angka.',
            'members.*.birth_date.required' => 'Tanggal lahir jamaah wajib diisi.',
            'members.*.birth_date.date_format' => 'Tanggal lahir harus berupa tanggal yang valid.',
            'members.*.birth_date.before_or_equal' => 'Tanggal lahir tidak boleh di masa depan.',
        ]);

        $membersData = $request->input('members', []);
        $memberCount = count($membersData);
        $memberBirthDate = Carbon::createFromFormat('Y-m-d', $membersData[0]['birth_date'])->startOfDay();
        $ageAtRegistration = $registrationCreatedAt->year - $memberBirthDate->year;
        if ($registrationCreatedAt->copy()->startOfDay()->lt($memberBirthDate->copy()->addYears($ageAtRegistration))) {
            $ageAtRegistration--;
        }
        $isUnder17AtRegistration = $ageAtRegistration < 17;
        if ($isUnder17AtRegistration && !$request->file('members.0.birth_certificate_file')) {
            return back()->withInput()->withErrors([
                'members.0.birth_certificate_file' => 'Akta Kelahiran wajib diunggah untuk jamaah yang berumur di bawah 17 tahun pada tanggal pendaftaran.',
            ]);
        }
        $identityGuard->assertUniqueForDeparture($membersData, (int) $request->package_id, $request->filled('package_variant_id') ? (int) $request->package_variant_id : null);
        $files = $request->file('members', []);
        $uploadedPaths = [];

        $currentUser = auth()->user();
        $isAdmin = $currentUser->isAdmin();

        if ($isAdmin && $request->exists('agent_id')) {
            return back()->withInput()->withErrors([
                'agent_id' => 'Atribusi agen tidak tersedia untuk pendaftaran Admin atau Super Admin.',
            ]);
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

            // Simpan kontak yang diberikan. Akun hanya ditautkan jika kedua kontak
            // cocok pada akun Jamaah yang sama; pendaftaran tidak membuat akun baru.
            $contact = $request->input('penanggung_jawab', []);
            $contactEmail = trim((string) ($contact['email'] ?? '')) ?: null;
            $contactPhone = trim((string) ($contact['phone'] ?? '')) ?: null;
            $user = null;
            if ($contactEmail !== null && $contactPhone !== null) {
                $candidate = User::query()
                    ->whereRaw('LOWER(email) = ?', [mb_strtolower($contactEmail)])
                    ->first();
                if ($candidate?->isJamaah()
                    && $this->normalizePhone($candidate->phone) === $this->normalizePhone($contactPhone)) {
                    $user = $candidate;
                }
            }

            // Atribusi agen: agen selalu atas nama dirinya sendiri; Admin/Super Admin
            // dapat mengaitkan pendaftaran ke agen lewat kode referral (opsional).
            $referralAgentId = null;
            if ($currentUser->isAgen()) {
                $referralAgentId = $currentUser->id;
            } elseif ($request->filled('referral_code')) {
                $referralAgentId = User::where('role', 'agen')
                    ->where('agent_code', strtoupper(trim((string) $request->input('referral_code'))))
                    ->where('agent_status', 'approved')
                    ->where('is_active', true)
                    ->value('id');
            }

            if ($user && $referralAgentId && !$user->referred_by_agent_id) {
                $user->forceFill(['referred_by_agent_id' => $referralAgentId])->save();
            }

            // Inisialisasi Pendaftaran
            $registration = Registration::create([
                'user_id' => $user?->id,
                'contact_email' => $contactEmail,
                'contact_phone' => $contactPhone,
                'created_by' => $currentUser->id,
                'agent_id' => $referralAgentId,
                'registration_source' => $referralAgentId ? 'agen' : $request->input('registration_source'),
                'package_id' => $package->id,
                'package_variant_id' => $variant?->id,
                'room_type' => $roomType,
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'agreement_accepted_at' => $request->boolean('agreement') ? now() : null,
                'created_at' => $registrationCreatedAt,
                'updated_at' => $registrationCreatedAt,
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

                $birthCertificatePath = null;
                if (isset($memberFiles['birth_certificate_file'])) {
                    $birthCertificatePath = $this->uploadRegistrationDocument($memberFiles['birth_certificate_file'], 'documents/birth');
                    $uploadedPaths[] = $birthCertificatePath;
                }

                $ijazahPath = null;
                if (isset($memberFiles['ijazah_file'])) {
                    $ijazahPath = $this->uploadRegistrationDocument($memberFiles['ijazah_file'], 'documents/ijazah');
                    $uploadedPaths[] = $ijazahPath;
                }

                $pasFotoPath = null;
                if (isset($memberFiles['pas_foto_file'])) {
                    $pasFotoPath = $this->uploadRegistrationDocument($memberFiles['pas_foto_file'], 'documents/pas_foto', isPhoto: true);
                    $uploadedPaths[] = $pasFotoPath;
                }

                $visaPath = null;
                if (isset($memberFiles['visa_file'])) {
                    $visaPath = $this->uploadRegistrationDocument($memberFiles['visa_file'], 'documents/visa');
                    $uploadedPaths[] = $visaPath;
                }

                $vaccinePath = null;
                if (isset($memberFiles['vaccine_file'])) {
                    $vaccinePath = $this->uploadRegistrationDocument($memberFiles['vaccine_file'], 'documents/vaccine');
                    $uploadedPaths[] = $vaccinePath;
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

                $medicalConditions = array_values(array_filter(
                    (array) ($member['medical_conditions'] ?? []),
                    fn ($condition) => is_string($condition) && array_key_exists($condition, RegistrationMember::MEDICAL_CONDITION_OPTIONS)
                ));

                $occupation = $member['occupation'] ?? null;
                if ($occupation === 'Lainnya') {
                    $occupationDetail = trim((string) ($member['occupation_other'] ?? ''));
                    $occupation = $occupationDetail !== '' ? 'Lainnya: ' . $occupationDetail : 'Lainnya';
                }

                $regMember = RegistrationMember::create([
                    'registration_id' => $registration->id,
                    'name' => $member['name'],
                    'birth_place' => $member['birth_place'] ?? null,
                    'birth_date' => $member['birth_date'] ?? null,
                    'gender' => $member['gender'] ?? null,
                    'marital_status' => $maritalStatus,
                    'last_education' => $member['last_education'] ?? null,
                    'occupation' => $occupation,
                    'medical_conditions' => $medicalConditions ?: null,
                    'covid_vaccine_dose' => $member['covid_vaccine_dose'] ?? null,
                    'nik' => $member['nik'],
                    'address' => $member['address'] ?? null,
                    'ktp_file' => $hasKtp ? $ktpPath : null,
                    'birth_certificate_file' => !$hasKtp ? $ktpPath : null,
                    'no_kk' => $member['no_kk'],
                    'kk_file' => $kkPath,
                    'no_passport' => $member['no_passport'] ?? null,
                    'passport_file' => $passportPath,
                    'marriage_book_file' => $marriagePath,
                    'birth_certificate_file' => $birthCertificatePath ?: (!$hasKtp ? $ktpPath : null),
                    'relationship' => null,
                    'has_ktp' => $hasKtp,
                    'document_status' => $docStatus,
                    'verified_at' => $isAdmin ? now() : null,
                    'verified_by' => $isAdmin ? $currentUser->id : null,
                ]);

                // Sinkronkan berkas ke tabel jamaah_documents
                $this->syncMemberDocuments(
                    member: $regMember,
                    docTypeMap: [
                        ($hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR) => $ktpPath,
                        DocumentType::CODE_KK => $kkPath,
                        DocumentType::CODE_PASPOR => $passportPath,
                        DocumentType::CODE_BUKU_NIKAH => $marriagePath,
                        DocumentType::CODE_AKTA_LAHIR => $birthCertificatePath,
                        DocumentType::CODE_IJAZAH => $ijazahPath,
                        DocumentType::CODE_PAS_FOTO => $pasFotoPath,
                        DocumentType::CODE_VISA => $visaPath,
                        DocumentType::CODE_VAKSIN_MENINGITIS => $vaccinePath,
                    ],
                    isAdmin: $isAdmin,
                    adminId: $isAdmin ? $currentUser->id : null
                );

                // Catat riwayat audit dokumen
                DocumentVerificationHistory::create([
                    'registration_member_id' => $regMember->id,
                    'status' => $isAdmin
                        ? RegistrationMember::DOC_STATUS_DISETUJUI
                        : RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                    'reason' => $isAdmin
                        ? "Pendaftaran manual oleh Admin {$currentUser->name} — dokumen terverifikasi otomatis."
                        : "Pendaftaran manual oleh Agen {$currentUser->name} — menunggu verifikasi dokumen.",
                    'action_by' => $currentUser->id,
                    'created_at' => now(),
                ]);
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

            DB::commit();

            AuditLog::record('registration_created', "Pendaftaran {$registration->registration_number} dibuat melalui " . $registration->registration_source . '.', $registration);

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
     * Sinkronkan berkas jamaah ke tabel jamaah_documents dengan status sesuai peran pendaftar.
     */
    protected function syncMemberDocuments(
        RegistrationMember $member,
        array $docTypeMap,
        bool $isAdmin,
        ?int $adminId = null
    ): void {
        $codes = array_keys(array_filter($docTypeMap));
        if (empty($codes)) {
            return;
        }

        $activeDocTypes = DocumentType::whereIn('code', $codes)->get()->keyBy('code');

        foreach ($docTypeMap as $code => $filePath) {
            if (empty($filePath) || !isset($activeDocTypes[$code])) {
                continue;
            }

            JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $member->id,
                    'document_type_id' => $activeDocTypes[$code]->id,
                ],
                [
                    'file_path' => $filePath,
                    'status' => $isAdmin ? JamaahDocument::STATUS_VALID : JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
                    'rejection_reason' => null,
                    'verified_by' => $isAdmin ? $adminId : null,
                    'verified_at' => $isAdmin ? now() : null,
                ]
            );
        }
    }

    protected function agentProfileRedirectMessage(User $user, AgentProfileReadiness $agentProfileReadiness): ?string
    {
        if (!$user->isAgen()) {
            return null;
        }

        // Pemeriksaan profil hanya berlaku sebelum agen memiliki pendaftaran pertamanya.
        $hasPriorRegistration = Registration::query()
            ->where(function ($query) use ($user) {
                $query->where('agent_id', $user->id)
                    ->orWhere('created_by', $user->id);
            })
            ->exists();

        if ($hasPriorRegistration) {
            return null;
        }

        $profileIssues = $agentProfileReadiness->issues($user);

        return $profileIssues ? $agentProfileReadiness->redirectMessage($profileIssues) : null;
    }

    private function normalizePhone(?string $phone): ?string
    {
        if ($phone === null || trim($phone) === '') {
            return null;
        }

        $digits = preg_replace('/\D+/', '', $phone);
        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }
        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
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
