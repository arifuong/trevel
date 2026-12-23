<?php

namespace App\Http\Controllers\Jamaah;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreRegistrationRequest;
use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Registration;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Models\AuditLog;
use App\Services\BookingStatusService;
use App\Services\DocumentRequirementService;
use App\Services\ImageUploadService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RegistrationController extends Controller
{
    public function __construct(
        protected ImageUploadService $imageUploadService
    ) {}

    /**
     * Tampilkan form pendaftaran paket & anggota keluarga.
     */
    public function create(Request $request)
    {
        $user = $request->user();

        // Satu akun hanya boleh memiliki 1 pendaftaran aktif pada satu waktu (Pencegahan Duplikasi).
        if ($user->hasActiveRegistration()) {
            $activeReg = $user->activeRegistration();
            $targetPkgId = $request->query('package_id');
            $targetSlug = $request->query('package');

            if ($activeReg && ($activeReg->package_id == $targetPkgId || ($targetSlug && $activeReg->package?->slug == $targetSlug))) {
                return redirect()->route('jamaah.my-registration')
                    ->with('warning', 'Anda sudah terdaftar pada paket ' . ($activeReg->package->name ?? 'ini') . '. Silakan pantau status pendaftaran dan kelengkapan dokumen Anda.');
            }

            return redirect()->route('jamaah.my-registration')
                ->with('warning', 'Anda sudah memiliki 1 pendaftaran yang sedang aktif pada paket ' . ($activeReg->package->name ?? 'sebelumnya') . '. Anda tidak dapat membuat pendaftaran baru sampai pendaftaran sebelumnya selesai atau dibatalkan.');
        }

        // Ambil paket yang aktif & masih ada kuota beserta varian-variannya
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
            }
        ])->where('status', 'aktif')->get()->filter(function ($pkg) {
            return $pkg->remaining_quota > 0;
        })->values();

        // Data paket untuk Alpine (termasuk fasilitas & pengecualian untuk modal detail).
        $packagesData = $packages->map(function ($pkg) {
            $data = $pkg->toArray();
            $data['includes_list'] = $pkg->includes->pluck('item')->values()->all();
            $data['excludes_list'] = $pkg->excludes->pluck('item')->values()->all();
            return $data;
        })->values();

        // Cari paket yang dipilih dari parameter (opsional)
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

        $referralAgentId = $request->session()->get('registration_referral_agent_id') ?: $user->referred_by_agent_id;
        $referralAgent = $referralAgentId
            ? User::where('id', $referralAgentId)
                ->where('role', 'agen')
                ->where('agent_status', 'approved')
                ->where('is_active', true)
                ->first()
            : null;

        return view('jamaah.registration.create', [
            'user' => $user,
            'packages' => $packages,
            'packagesData' => $packagesData,
            'selectedPackage' => $selectedPackage,
            'selectedVariantId' => $selectedVariantId,
            'selectedRoomType' => $selectedRoomType,
            'documentTypes' => $documentTypes,
            'referralCode' => $referralAgent?->agent_code ?? '',
        ]);
    }

    /**
     * Tampilkan detail paket di dalam portal Jamaah (tetap di dalam akun, bukan landing page).
     */
    public function showPackageDetail(string $slug, \App\Services\PackageQuotaService $packageQuotaService)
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

        $packageQuotaService->applyToPackages(collect([$packageModel]));

        return view('shared.package-detail', [
            'packageModel' => $packageModel,
            'layoutComponent' => 'layouts.jamaah',
            'backRoute' => route('jamaah.registration.create'),
        ]);
    }

    /**
     * Simpan pendaftaran paket dan seluruh anggota keluarga + upload & kompresi dokumen.
     * PRD Section 6.3, 6.4, 9, 10, 11
     */
    public function store(StoreRegistrationRequest $request, \App\Services\RegistrationIdentityGuard $identityGuard)
    {
        $user = $request->user();
        $membersData = $request->input('members', []);
        $memberCount = count($membersData);
        $identityGuard->assertUniqueForDeparture($membersData, (int) $request->package_id, $request->filled('package_variant_id') ? (int) $request->package_variant_id : null);
        $files = $request->file('members', []);
        $uploadedPaths = [];

        DB::beginTransaction();

        try {
            // Lock and read fresh records from database, ensuring only active package and variant are processed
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

            // Concurrency-safe fresh quota validation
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
                    return back()->withInput()->with('error', 'Paket yang Anda pilih sudah Sold Out / kuota kursi telah habis.');
                }
                return back()->withInput()->with('error', "Sisa kuota paket ({$packageRemaining} kursi) tidak mencukupi untuk mendaftarkan {$memberCount} jamaah.");
            }

            // 1. Buat Pendaftaran Utama
            // Prioritas referral: input kode referral pada form daftar paket ->
            // session link landing (?ref=) -> agen yang terhubung ke akun jamaah.
            $agentId = null;
            if ($request->filled('referral_code')) {
                $referralAgent = User::where('role', 'agen')
                    ->where('agent_code', strtoupper(trim($request->input('referral_code'))))
                    ->where('agent_status', 'approved')
                    ->where('is_active', true)
                    ->first();

                if ($referralAgent) {
                    $agentId = $referralAgent->id;
                    if (!$user->referred_by_agent_id) {
                        $user->forceFill(['referred_by_agent_id' => $referralAgent->id])->save();
                    }
                }
            } else {
                $referralAgentId = $request->session()->get('registration_referral_agent_id');
                $agentId = $referralAgentId ?: $user->referred_by_agent_id;
            }

            $registration = Registration::create([
                'user_id' => $user->id,
                'created_by' => null,
                'agent_id' => $agentId,
                'registration_source' => $agentId ? 'agen' : 'website',
                'package_id' => $package->id,
                'package_variant_id' => $variant?->id,
                'room_type' => $roomType,
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'agreement_accepted_at' => $request->boolean('agreement') ? now() : null,
            ]);

            // 2. Simpan Anggota Keluarga & Upload Dokumen dengan Kompresi Otomatis
            foreach ($membersData as $index => $member) {
                $memberFiles = $files[$index] ?? [];

                // Upload & Kompres KTP
                $ktpPath = null;
                if (isset($memberFiles['ktp_file'])) {
                    $ktpPath = $this->uploadRegistrationDocument($memberFiles['ktp_file'], 'documents/ktp');
                    $uploadedPaths[] = $ktpPath;
                }

                // Upload & Kompres KK
                $kkPath = null;
                if (isset($memberFiles['kk_file'])) {
                    $kkPath = $this->uploadRegistrationDocument($memberFiles['kk_file'], 'documents/kk');
                    $uploadedPaths[] = $kkPath;
                }

                // Upload & Kompres Paspor
                $passportPath = null;
                if (isset($memberFiles['passport_file'])) {
                    $passportPath = $this->uploadRegistrationDocument($memberFiles['passport_file'], 'documents/passport');
                    $uploadedPaths[] = $passportPath;
                }

                // Upload & Kompres Buku Nikah
                $marriagePath = null;
                if (isset($memberFiles['marriage_book_file'])) {
                    $marriagePath = $this->uploadRegistrationDocument($memberFiles['marriage_book_file'], 'documents/marriage');
                    $uploadedPaths[] = $marriagePath;
                }

                // Upload & Kompres Akta Lahir
                $birthPath = null;
                if (isset($memberFiles['birth_certificate_file'])) {
                    $birthPath = $this->uploadRegistrationDocument($memberFiles['birth_certificate_file'], 'documents/birth');
                    $uploadedPaths[] = $birthPath;
                }

                // Upload & Kompres Ijazah
                $ijazahPath = null;
                if (isset($memberFiles['ijazah_file'])) {
                    $ijazahPath = $this->uploadRegistrationDocument($memberFiles['ijazah_file'], 'documents/ijazah');
                    $uploadedPaths[] = $ijazahPath;
                }

                // Upload & Kompres Pas Foto
                $pasFotoPath = null;
                if (isset($memberFiles['pas_foto_file'])) {
                    $pasFotoPath = $this->uploadRegistrationDocument($memberFiles['pas_foto_file'], 'documents/pas_foto', isPhoto: true);
                    $uploadedPaths[] = $pasFotoPath;
                }

                // Upload & Kompres Visa Umrah
                $visaPath = null;
                if (isset($memberFiles['visa_file'])) {
                    $visaPath = $this->uploadRegistrationDocument($memberFiles['visa_file'], 'documents/visa');
                    $uploadedPaths[] = $visaPath;
                }

                // Upload & Kompres Sertifikat Vaksin Meningitis
                $vaccinePath = null;
                if (isset($memberFiles['vaccine_file'])) {
                    $vaccinePath = $this->uploadRegistrationDocument($memberFiles['vaccine_file'], 'documents/vaccine');
                    $uploadedPaths[] = $vaccinePath;
                }

                $maritalStatus = $member['marital_status'] ?? null;
                if (empty($maritalStatus)) {
                    $maritalStatus = in_array($member['relationship'] ?? '', ['suami', 'istri']) ? 'menikah' : 'belum_menikah';
                }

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
                    'ktp_file' => $ktpPath,
                    'no_kk' => $member['no_kk'],
                    'kk_file' => $kkPath,
                    'no_passport' => $member['no_passport'] ?? null,
                    'passport_file' => $passportPath,
                    'relationship' => $member['relationship'],
                    'has_ktp' => filter_var($member['has_ktp'] ?? true, FILTER_VALIDATE_BOOLEAN),
                    'marriage_book_file' => $marriagePath,
                    'birth_certificate_file' => $birthPath,
                    'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                ]);

                // Simpan berkas yang diunggah ke tabel jamaah_documents
                $docTypeMapping = [
                    DocumentType::CODE_KTP => $ktpPath,
                    DocumentType::CODE_KK => $kkPath,
                    DocumentType::CODE_PASPOR => $passportPath,
                    DocumentType::CODE_BUKU_NIKAH => $marriagePath,
                    DocumentType::CODE_AKTA_LAHIR => $birthPath,
                    DocumentType::CODE_IJAZAH => $ijazahPath,
                    DocumentType::CODE_PAS_FOTO => $pasFotoPath,
                    DocumentType::CODE_VISA => $visaPath,
                    DocumentType::CODE_VAKSIN_MENINGITIS => $vaccinePath,
                ];

                $activeDocTypes = DocumentType::whereIn('code', array_keys(array_filter($docTypeMapping)))->get()->keyBy('code');

                foreach ($docTypeMapping as $code => $filePath) {
                    if ($filePath && isset($activeDocTypes[$code])) {
                        JamaahDocument::updateOrCreate(
                            [
                                'registration_member_id' => $regMember->id,
                                'document_type_id' => $activeDocTypes[$code]->id,
                            ],
                            [
                                'file_path' => $filePath,
                                'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
                            ]
                        );
                    }
                }

                // Sinkronkan ke profil user jika pemesan utama
                if ($member['relationship'] === 'diri_sendiri') {
                    $user->update([
                        'birth_place' => $member['birth_place'] ?? $user->birth_place,
                        'birth_date' => $member['birth_date'] ?? $user->birth_date,
                        'gender' => $member['gender'] ?? $user->gender,
                        'address' => $member['address'] ?? $user->address,
                    ]);
                }
            }

            // 3. Hitung Harga Resmi Database & Buat Tagihan Invoice (Batas DP = 7 hari)
            $totalPrice = $registration->calculateOfficialTotalPrice();
            $dpDueDate = Carbon::now()->addDays(7); // PRD Rule: 7 hari batas waktu pembayaran DP

            Invoice::create([
                'registration_id' => $registration->id,
                'total_price' => $totalPrice,
                'total_paid' => 0,
                'remaining_balance' => $totalPrice,
                'due_date' => $dpDueDate,
            ]);

            // 4. Set status ke Menunggu Pembayaran DP
            $registration->update([
                'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
            ]);

            DB::commit();

            // Referral sudah terpakai pada pendaftaran ini; bersihkan session.
            $request->session()->forget(['registration_referral_agent_id', 'registration_referral_code']);

            AuditLog::record('registration_created', "Pendaftaran {$registration->registration_number} dibuat melalui " . $registration->registration_source . '.', $registration);

            return redirect()->route('jamaah.my-registration')
                ->with('success', 'Pendaftaran berhasil dikirim! Dokumen Anda sedang menunggu verifikasi oleh tim PT. Zein Internasional.');

        } catch (\Exception $e) {
            DB::rollBack();

            // Bersihkan file fisik yang sempat terunggah jika DB gagal commit
            foreach ($uploadedPaths as $path) {
                $this->imageUploadService->deleteFile($path);
            }

            return back()->withInput()->with('error', 'Terjadi kendala saat menyimpan pendaftaran: ' . $e->getMessage());
        }
    }

    /**
     * Halaman "Status Pendaftaran Saya" (/my-registration).
     * PRD Section 11: Menampilkan indikator tahapan (step indicator), detail pendaftaran,
     * dan halaman "Dokumen Saya" dengan 2 section (Kelompok A + Kelompok B).
     */
    public function show(Request $request, BookingStatusService $bookingStatusService, DocumentRequirementService $docRequirementService)
    {
        $user = $request->user();
        
        $registrationQuery = $user->registrations()
            ->with([
                'package',
                'packageVariant',
                'members.documents.documentType',
                'invoice',
                'payments',
                'latestCancellation'
            ]);

        if ($reqId = $request->query('id')) {
            $registration = $registrationQuery->where('id', $reqId)->first();
        } else {
            $registration = $registrationQuery->latest()->first();
        }

        $departureSummary = null;
        $documentsSummary = null;
        if ($registration) {
            // Sinkronisasi status booking jika sudah lunas
            $bookingStatusService->evaluateStatus($registration);
            $registration->refresh();
            
            // Summary lama untuk backward-compatibility dengan departureSummary
            $departureSummary = $bookingStatusService->getDepartureDocumentsSummary($registration);
            
            // Summary baru: Seluruh dokumen (Kelompok A + B) untuk halaman "Dokumen Saya"
            $documentsSummary = $docRequirementService->getDocumentsSummary($registration);
        }

        return view('jamaah.registration.status', [
            'user' => $user,
            'registration' => $registration,
            'departureSummary' => $departureSummary,
            'documentsSummary' => $documentsSummary,
        ]);
    }

    /**
     * Jamaah: Pengajuan Ulang Lengkap (Revisi Total Data Identitas & Seluruh Dokumen).
     *
     * WORKFLOW RULES (REVISI TOTAL):
     * - Ketika status Ditolak, Jamaah WAJIB mengisi kembali SELURUH data identitas (Nama, NIK, No. KK)
     *   dan mengunggah kembali SELURUH dokumen persyaratan (KTP, KK, Paspor, Dokumen Pelengkap).
     * - Data lama tidak otomatis dianggap sebagai data final baru.
     * - Partial submission (hanya data tertentu atau dokumen tertentu) DITOLAK oleh backend.
     * - Setelah submit seluruh data & dokumen: DITOLAK -> MENUNGGU_VERIFIKASI (Pending).
     * - Dokumen yang sudah VERIFIED (Disetujui) tidak boleh diubah.
     */
    public function updateMemberDocument(Request $request, RegistrationMember $member)
    {
        $user = $request->user();

        // Pastikan anggota ini milik pendaftaran aktif user yang login
        if ($member->registration->user_id !== $user->id) {
            abort(403, 'Akses tidak sah.');
        }

        // Guard status (fast path): pendaftaran yang sudah dibatalkan/selesai tidak boleh direvisi.
        // Pengecekan ini diulang di dalam transaksi + row lock di bawah agar aman terhadap
        // perubahan status bersamaan (mis. CancelExpiredDpRegistrations).
        if (in_array($member->registration->status, [Registration::STATUS_SELESAI, Registration::STATUS_DIBATALKAN], true)) {
            return back()->with('error', 'Pendaftaran telah berstatus ' . $member->registration->status_label . ' dan data atau dokumen tidak dapat diubah lagi.');
        }

        // CRITICAL GUARD: Dokumen yang sudah VERIFIED tidak boleh diubah
        if ($member->isVerified()) {
            return back()->with('error', 'Dokumen yang sudah diverifikasi tidak dapat diubah. Status verifikasi bersifat final.');
        }

        // ══════════════════════════════════════════════════════════════════════
        // REVISI TOTAL: Validasi Data Identitas + Seluruh Dokumen Persyaratan
        // ══════════════════════════════════════════════════════════════════════
        $rules = [
            'name' => ['required', 'string', 'max:255'],
            'birth_place' => ['required', 'string', 'max:100'],
            'birth_date' => ['required', 'date'],
            'gender' => ['required', 'in:laki-laki,perempuan'],
            'nik' => ['required', 'string', 'digits:16', 'regex:/^[0-9]{16}$/'],
            'address' => ['required', 'string', 'max:1000'],
            'no_kk' => ['required', 'string', 'digits:16', 'regex:/^[0-9]{16}$/'],
            'no_passport' => ['nullable', 'string', 'max:50'],
            'relationship' => ['required', 'in:diri_sendiri,suami,istri,anak,orang_tua,saudara'],
            'ktp_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'kk_file' => ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
            'passport_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'],
        ];

        $messages = [
            'name.required' => 'Nama lengkap jamaah wajib diisi ulang sesuai KTP.',
            'birth_place.required' => 'Tempat lahir wajib diisi sesuai KTP.',
            'birth_date.required' => 'Tanggal lahir wajib diisi sesuai KTP.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'gender.required' => 'Jenis kelamin wajib dipilih sesuai KTP.',
            'gender.in' => 'Pilihan jenis kelamin harus Laki-laki atau Perempuan sesuai KTP.',
            'nik.required' => 'NIK wajib diisi ulang.',
            'nik.digits' => 'NIK harus berupa tepat 16 angka (0–9).',
            'nik.regex' => 'NIK hanya boleh berisi angka (0–9) tanpa huruf, spasi, atau simbol.',
            'address.required' => 'Alamat tinggal wajib diisi persis sesuai KTP.',
            'no_kk.required' => 'Nomor Kartu Keluarga (KK) wajib diisi ulang.',
            'no_kk.digits' => 'Nomor Kartu Keluarga (KK) harus berupa tepat 16 angka (0–9).',
            'no_kk.regex' => 'Nomor Kartu Keluarga (KK) hanya boleh berisi angka (0–9) tanpa huruf, spasi, atau simbol.',
            'relationship.required' => 'Hubungan keluarga wajib dipilih.',
            'relationship.in' => 'Hubungan keluarga tidak valid.',
            'ktp_file.required' => 'Foto / Scan KTP wajib diunggah ulang.',
            'ktp_file.mimes' => 'Format file KTP harus berupa JPG, JPEG, PNG, atau WEBP.',
            'ktp_file.max' => 'Ukuran file KTP maksimal 10 MB.',
            'kk_file.required' => 'Foto / Scan Kartu Keluarga (KK) wajib diunggah ulang.',
            'kk_file.mimes' => 'Format file KK harus berupa JPG, JPEG, PNG, atau WEBP.',
            'kk_file.max' => 'Ukuran file KK maksimal 10 MB.',
            'passport_file.mimes' => 'Format file Paspor harus berupa JPG, JPEG, PNG, atau WEBP.',
            'passport_file.max' => 'Ukuran file Paspor maksimal 10 MB.',
        ];

        if (in_array($request->relationship, ['suami', 'istri'])) {
            $rules['marriage_book_file'] = ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
            $messages['marriage_book_file.required'] = 'Scan Buku Nikah wajib diunggah ulang untuk pasangan suami/istri.';
            $messages['marriage_book_file.mimes'] = 'Format file Buku Nikah harus berupa JPG, JPEG, PNG, atau WEBP.';
            $messages['marriage_book_file.max'] = 'Ukuran file Buku Nikah maksimal 10 MB.';
        }

        if ($request->relationship === 'anak') {
            $rules['birth_certificate_file'] = ['required', 'file', 'mimes:jpg,jpeg,png,webp', 'max:10240'];
            $messages['birth_certificate_file.required'] = 'Scan Akta Kelahiran wajib diunggah ulang untuk pendaftaran anak.';
            $messages['birth_certificate_file.mimes'] = 'Format file Akta Kelahiran harus berupa JPG, JPEG, PNG, atau WEBP.';
            $messages['birth_certificate_file.max'] = 'Ukuran file Akta Kelahiran maksimal 10 MB.';
        }

        $request->validate($rules, $messages);

        try {
            DB::beginTransaction();

            // Lock baris registrasi agar status tidak berubah bersamaan (mis. CancelExpiredDpRegistrations)
            // selama berkas/data sedang ditulis. Status dibaca ulang setelah lock didapat.
            $registration = Registration::whereKey($member->registration_id)
                ->lockForUpdate()
                ->first();

            if (!$registration || (int) $registration->user_id !== (int) $user->id) {
                abort(403, 'Akses tidak sah.');
            }

            // Guard status otoritatif (setelah lock).
            if (in_array($registration->status, [Registration::STATUS_SELESAI, Registration::STATUS_DIBATALKAN], true)) {
                DB::rollBack();
                return back()->with('error', 'Pendaftaran telah berstatus ' . $registration->status_label . ' dan data atau dokumen tidak dapat diubah lagi.');
            }

            // Lock & baca ulang anggota agar status verifikasi tidak berubah bersamaan.
            $lockedMember = RegistrationMember::whereKey($member->id)
                ->lockForUpdate()
                ->first();

            if (!$lockedMember || (int) $lockedMember->registration_id !== (int) $registration->id) {
                abort(404);
            }

            if ($lockedMember->isVerified()) {
                DB::rollBack();
                return back()->with('error', 'Dokumen yang sudah diverifikasi tidak dapat diubah. Status verifikasi bersifat final.');
            }

            // Upload & ganti file KTP
            $newKtpPath = $this->imageUploadService->replaceFile(
                oldPath: $lockedMember->ktp_file,
                newFile: $request->file('ktp_file'),
                directory: 'documents/ktp',
                type: 'document'
            );

            // Upload & ganti file KK
            $newKkPath = $this->imageUploadService->replaceFile(
                oldPath: $lockedMember->kk_file,
                newFile: $request->file('kk_file'),
                directory: 'documents/kk',
                type: 'document'
            );

            // Upload & ganti file Paspor (opsional)
            $newPassportPath = $lockedMember->passport_file;
            if ($request->hasFile('passport_file')) {
                $newPassportPath = $this->imageUploadService->replaceFile(
                    oldPath: $lockedMember->passport_file,
                    newFile: $request->file('passport_file'),
                    directory: 'documents/passport',
                    type: 'document'
                );
            }

            $updateData = [
                'name' => trim($request->name),
                'birth_place' => trim($request->birth_place),
                'birth_date' => $request->birth_date,
                'gender' => $request->gender,
                'nik' => trim($request->nik),
                'address' => trim($request->address),
                'no_kk' => trim($request->no_kk),
                'no_passport' => $request->no_passport ? trim($request->no_passport) : null,
                'relationship' => $request->relationship,
                'marital_status' => $request->marital_status ?? (in_array($request->relationship, ['suami', 'istri']) ? 'menikah' : ($lockedMember->marital_status ?? 'belum_menikah')),
                'ktp_file' => $newKtpPath,
                'kk_file' => $newKkPath,
                'passport_file' => $newPassportPath,
                'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                'rejection_reason' => null,
                'rejected_at' => null,
                'rejected_by' => null,
            ];

            // Upload & ganti Buku Nikah jika ada
            if ($request->hasFile('marriage_book_file')) {
                $updateData['marriage_book_file'] = $this->imageUploadService->replaceFile(
                    oldPath: $lockedMember->marriage_book_file,
                    newFile: $request->file('marriage_book_file'),
                    directory: 'documents/marriage',
                    type: 'document'
                );
            }

            // Upload & ganti Akta Lahir jika ada
            if ($request->hasFile('birth_certificate_file')) {
                $updateData['birth_certificate_file'] = $this->imageUploadService->replaceFile(
                    oldPath: $lockedMember->birth_certificate_file,
                    newFile: $request->file('birth_certificate_file'),
                    directory: 'documents/birth',
                    type: 'document'
                );
            }

            $lockedMember->update($updateData);

            // Sinkronisasi data akun pemesan utama jika diri sendiri
            if ($lockedMember->relationship === 'diri_sendiri') {
                $userUpdates = ['name' => trim($request->name)];
                if ($request->filled('birth_place')) $userUpdates['birth_place'] = trim($request->birth_place);
                if ($request->filled('birth_date')) $userUpdates['birth_date'] = $request->birth_date;
                if ($request->filled('gender')) $userUpdates['gender'] = $request->gender;
                if ($request->filled('address')) $userUpdates['address'] = trim($request->address);
                if ($request->filled('phone')) $userUpdates['phone'] = trim($request->phone);
                $user->update($userUpdates);
            }

            // Simpan audit history
            DocumentVerificationHistory::create([
                'registration_member_id' => $lockedMember->id,
                'status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                'reason' => 'Jamaah mengajukan ulang seluruh data identitas dan dokumen persyaratan (Revisi Total)',
                'action_by' => $user->id,
                'created_at' => now(),
            ]);

            // Pastikan status registrasi utama kembali ke MENUNGGU_VERIFIKASI_DOKUMEN
            if ($registration->status !== Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN) {
                $registration->update([
                    'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                ]);
            }

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return back()->with('success', 'Seluruh data identitas dan dokumen persyaratan berhasil diajukan ulang! Pengajuan dokumen ' . $member->name . ' kini kembali berstatus Menunggu Verifikasi.');
    }

    /**
     * Jamaah: Unggah / Ganti Dokumen (Semua jenis — Kelompok A maupun Kelompok B).
     * Route tetap kompatibel: jamaah.members.departure-documents.upload
     */
    public function uploadDepartureDocument(Request $request, RegistrationMember $member, DocumentType $documentType, BookingStatusService $bookingStatusService)
    {
        $user = $request->user();

        // Validasi otorisasi kepemilikan
        if ($member->registration->user_id !== $user->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengunggah dokumen anggota ini.');
        }

        // Cek dokumen existing
        $existingDoc = JamaahDocument::where('registration_member_id', $member->id)
            ->where('document_type_id', $documentType->id)
            ->first();

        if ($existingDoc && $existingDoc->isValid()) {
            return back()->with('warning', "Dokumen {$documentType->name} untuk {$member->name} sudah diverifikasi dan valid, tidak perlu diunggah ulang.");
        }

        if ($existingDoc && $existingDoc->isPending()) {
            return back()->with('warning', "Dokumen {$documentType->name} untuk {$member->name} sedang dalam proses verifikasi oleh admin.");
        }

        // Guard penguncian pilihan dokumen identitas
        $isIdentityDoc = in_array($documentType->code, [
            DocumentType::CODE_KTP,
            DocumentType::CODE_AKTA_LAHIR,
            DocumentType::CODE_IJAZAH,
        ]);

        if ($isIdentityDoc) {
            $hasKtpSubmitted = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->whereNotNull('file_path')->exists() || !empty($member->ktp_file);
            $hasAktaSubmitted = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_AKTA_LAHIR))->whereNotNull('file_path')->exists() || !empty($member->birth_certificate_file);
            $hasIjazahSubmitted = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_IJAZAH))->whereNotNull('file_path')->exists();

            if ($member->has_ktp && $hasKtpSubmitted && $documentType->code !== DocumentType::CODE_KTP) {
                if (!($member->relationship === 'anak' && $documentType->code === DocumentType::CODE_AKTA_LAHIR)) {
                    if ($request->wantsJson()) {
                        return response()->json(['message' => 'Pilihan dokumen identitas Anda sudah terkunci pada KTP.'], 422);
                    }
                    return back()->with('warning', 'Pilihan dokumen identitas Anda sudah terkunci pada KTP.');
                }
            }

            if (!$member->has_ktp) {
                if ($documentType->code === DocumentType::CODE_KTP) {
                    if ($request->wantsJson()) {
                        return response()->json(['message' => 'Pilihan dokumen identitas Anda telah ditetapkan tanpa KTP.'], 422);
                    }
                    return back()->with('warning', 'Pilihan dokumen identitas Anda telah ditetapkan tanpa KTP.');
                }
                if ($hasAktaSubmitted && $documentType->code === DocumentType::CODE_IJAZAH) {
                    if ($request->wantsJson()) {
                        return response()->json(['message' => 'Pilihan dokumen pengganti Anda sudah terkunci pada Akta Kelahiran.'], 422);
                    }
                    return back()->with('warning', 'Pilihan dokumen pengganti Anda sudah terkunci pada Akta Kelahiran.');
                }
                if ($hasIjazahSubmitted && $documentType->code === DocumentType::CODE_AKTA_LAHIR) {
                    if ($request->wantsJson()) {
                        return response()->json(['message' => 'Pilihan dokumen pengganti Anda sudah terkunci pada Ijazah.'], 422);
                    }
                    return back()->with('warning', 'Pilihan dokumen pengganti Anda sudah terkunci pada Ijazah.');
                }
            }
        }

        // Aturan validasi file
        $isPhoto = in_array($documentType->code, [DocumentType::CODE_PAS_FOTO, 'FOTO_VISA', 'PAS_FOTO']);
        $allowsPdf = str_contains($documentType->allowed_mimes ?? '', 'pdf');
        $mimesRule = $isPhoto ? 'mimes:jpg,jpeg,png,webp' : ($allowsPdf ? 'mimes:jpg,jpeg,png,webp,pdf' : 'mimes:jpg,jpeg,png,webp');

        $request->validate([
            'file' => ['required', 'file', $mimesRule, 'max:10240'],
        ], [
            'file.required' => "File {$documentType->name} wajib dipilih.",
            'file.mimes' => $isPhoto
                ? "Format file {$documentType->name} harus berformat JPG, JPEG, PNG, atau WEBP."
                : ($allowsPdf ? 'Format file harus JPG, JPEG, PNG, WEBP, atau PDF.' : 'Format file harus JPG, JPEG, PNG, atau WEBP.'),
            'file.max' => 'Ukuran file dokumen maksimal 10 MB.',
        ]);

        $file = $request->file('file');
        $directory = 'documents/' . strtolower($documentType->code);

        DB::beginTransaction();
        try {
            $uploadedPath = null;
            $extension = strtolower($file->getClientOriginalExtension());

            if ($extension === 'pdf') {
                // PDF disimpan langsung ke storage public
                $fileName = time() . '_' . \Illuminate\Support\Str::random(12) . '.' . $extension;
                $uploadedPath = $file->storeAs($directory, $fileName, 'public');

                // Hapus file lama jika ada
                if ($existingDoc && $existingDoc->file_path) {
                    $this->imageUploadService->deleteFile($existingDoc->file_path);
                }
            } else {
                // Gambar dikompresi melalui ImageUploadService
                $uploadedPath = $this->imageUploadService->replaceFile(
                    oldPath: $existingDoc?->file_path,
                    newFile: $file,
                    directory: $directory,
                    type: 'document'
                );
            }

            JamaahDocument::updateOrCreate(
                [
                    'registration_member_id' => $member->id,
                    'document_type_id' => $documentType->id,
                ],
                [
                    'file_path' => $uploadedPath,
                    'status' => JamaahDocument::STATUS_MENUNGGU_VERIFIKASI,
                    'rejection_reason' => null,
                    'verified_by' => null,
                    'verified_at' => null,
                ]
            );

            // Simpan audit history
            DocumentVerificationHistory::create([
                'registration_member_id' => $member->id,
                'status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                'reason' => ($existingDoc && $existingDoc->isRejected())
                    ? "Jamaah mengunggah ulang berkas perbaikan: {$documentType->name}"
                    : "Jamaah mengunggah berkas: {$documentType->name}",
                'action_by' => $user->id,
                'created_at' => now(),
            ]);

            // Sinkronisasi status has_ktp jika mengunggah dokumen identitas
            if ($documentType->code === DocumentType::CODE_KTP) {
                $member->update(['has_ktp' => true]);
            } elseif (in_array($documentType->code, [DocumentType::CODE_AKTA_LAHIR, DocumentType::CODE_IJAZAH])) {
                $member->update(['has_ktp' => false]);
            }

            // Sinkronisasi kolom legacy pada tabel registration_members untuk kompatibilitas
            $legacyField = match ($documentType->code) {
                DocumentType::CODE_KTP => 'ktp_file',
                DocumentType::CODE_KK => 'kk_file',
                DocumentType::CODE_PASPOR => 'passport_file',
                DocumentType::CODE_BUKU_NIKAH => 'marriage_book_file',
                DocumentType::CODE_AKTA_LAHIR => 'birth_certificate_file',
                default => null,
            };
            if ($legacyField) {
                $member->update([$legacyField => $uploadedPath]);
            }

            // Jika mengunggah dokumen Tahap 1, sinkronkan status Tahap 1 anggota
            if ($documentType->blocking_stage === DocumentType::BLOCKING_STAGE_TAHAP_1 || $documentType->phase === DocumentType::PHASE_AWAL) {
                $docReqService = app(\App\Services\DocumentRequirementService::class);
                $docReqService->syncMemberStageOneStatus($member);
            }

            DB::commit();

            // Evaluasi status booking melalui BookingStatusService
            $bookingStatusService->evaluateStatus($member->registration);

            return back()->with('success', "Dokumen {$documentType->name} untuk {$member->name} berhasil diunggah dan sedang menunggu verifikasi admin.");
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Terjadi kesalahan saat mengunggah dokumen: ' . $e->getMessage());
        }
    }

    /**
     * Update status kepemilikan KTP member secara dinamis (checkbox 'Saya belum memiliki KTP').
     */
    public function updateHasKtp(Request $request, RegistrationMember $member)
    {
        if ($member->registration->user_id !== $request->user()->id) {
            abort(403, 'Anda tidak memiliki akses untuk mengubah status dokumen anggota ini.');
        }

        // Cek apakah dokumen identitas sudah pernah diajukan
        $hasKtpDoc = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_KTP))->whereNotNull('file_path')->exists() || !empty($member->ktp_file);
        $hasAktaDoc = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_AKTA_LAHIR))->whereNotNull('file_path')->exists() || !empty($member->birth_certificate_file);
        $hasIjazahDoc = $member->documents()->whereHas('documentType', fn($q) => $q->where('code', DocumentType::CODE_IJAZAH))->whereNotNull('file_path')->exists();

        if ($hasKtpDoc || $hasAktaDoc || $hasIjazahDoc) {
            return response()->json([
                'success' => false,
                'message' => 'Status kepemilikan KTP tidak dapat diubah karena dokumen identitas sudah diajukan.',
                'has_ktp' => (bool) $member->has_ktp,
            ], 422);
        }

        $hasKtp = $request->boolean('has_ktp', true);
        $member->update(['has_ktp' => $hasKtp]);

        return response()->json([
            'success' => true,
            'has_ktp' => (bool) $member->has_ktp,
            'member_id' => $member->id,
        ]);
    }

    /**
     * Upload berkas dokumen (gambar atau PDF) ke storage public.
     */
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
