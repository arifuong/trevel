<?php

namespace Database\Seeders;

use App\Models\Airline;
use App\Models\DocumentType;
use App\Models\Hotel;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\PackageVariantPrice;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\DocumentRequirementService;
use App\Services\DummyDataCleaner;
use Carbon\Carbon;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

/**
 * Seeder data dummy untuk menguji seluruh tab Laporan & Rekapitulasi.
 *
 * Penanda data dummy:
 * - email berakhiran @dummy.test
 * - agent_code berawalan DUM
 * - nama paket berawalan [DUMMY]
 *
 * TIDAK dipanggil otomatis oleh DatabaseSeeder.
 */
class DummyReportSeeder extends Seeder
{
    private \Faker\Generator $faker;

    /** @var \Illuminate\Support\Collection<string,DocumentType> */
    private $docTypes;

    private int $receiptCounter = 1;

    private int $memberCounter = 0;

    private bool $specialSeatUsed = false;

    private string $dummyFile = DummyDataCleaner::FILE_DIRECTORY . '/placeholder.jpg';

    /**
     * Nama fiktif dengan variasi panjang dan karakter khusus (apostrof, titik, tanda hubung).
     */
    private array $specialNames = [
        'Muhammad Rizky Abdurrahman Al-Farizi',
        "Siti Nur'aini binti Abdullah",
        'Dr. H. Mohammad Saifuddin, M.A.',
        'Aisyah Az-Zahra Putri',
        'Abdul Rahman bin Muhammad Al-Hadrami',
        'Nurul Fadhilah, S.Pd.',
        "Fatimah Az-Zahra binti Husain",
        'Raden Mas Aryo Wicaksono-Prabowo',
    ];

    public function run(): void
    {
        if (app()->environment('production')) {
            $this->command->error('❌ DummyReportSeeder DILARANG dijalankan di environment production!');
            return;
        }

        if (!app()->environment(['local', 'testing'])) {
            $this->command->error('❌ DummyReportSeeder hanya boleh dijalankan pada environment local/testing.');
            return;
        }

        $this->faker = Faker::create('id_ID');
        $this->docTypes = DocumentType::all()->keyBy('code');

        if ($this->docTypes->isEmpty()) {
            $this->command->error('❌ document_types kosong. Jalankan migrasi/seeder master terlebih dahulu.');
            return;
        }

        $admin = User::query()
            ->whereIn('role', ['admin', 'super_admin'])
            ->orderByRaw("CASE WHEN role = 'super_admin' THEN 0 ELSE 1 END")
            ->first();

        if (!$admin) {
            $this->command->error('❌ Tidak ada akun admin/super_admin. Jalankan AdminSeeder terlebih dahulu.');
            return;
        }

        $this->command->info('🧹 Membersihkan data dummy sebelumnya...');
        $cleaner = app(DummyDataCleaner::class);
        $cleaner->purge();

        $this->ensurePlaceholderFile();

        $agents = $this->createAgents($admin);
        $packages = $this->createPackages();
        $this->createRegistrations($admin, $agents['referral'], $packages);
        $this->finalizePackageQuota($packages);

        \Illuminate\Support\Facades\Cache::forget('landing_packages_data');

        $this->command->info('✅ Seeder selesai.');
        $this->printSummary();
    }

    /**
     * @return array{all: array<int,User>, referral: array<int,User>}
     */
    private function createAgents(User $admin): array
    {
        $definitions = [
            ['name' => 'H. Ahmad Suryadi',          'email' => 'agen.suryadi@dummy.test',   'status' => 'approved', 'active' => true,  'referral' => true],
            ['name' => 'Hj. Laila Nuraini',         'email' => 'agen.laila@dummy.test',     'status' => 'approved', 'active' => true,  'referral' => true],
            ['name' => 'Muhammad Fadlan',           'email' => 'agen.fadlan@dummy.test',    'status' => 'approved', 'active' => true,  'referral' => true],
            ['name' => 'Siti Aminah Rahmawati',     'email' => 'agen.aminah@dummy.test',    'status' => 'approved', 'active' => true,  'referral' => true],
            ['name' => 'Budi Hartono (Pending)',    'email' => 'agen.pending@dummy.test',   'status' => 'pending',  'active' => true,  'referral' => false],
            ['name' => 'Iwan Setiawan (Ditolak)',   'email' => 'agen.rejected@dummy.test',  'status' => 'rejected', 'active' => true,  'referral' => false],
            ['name' => 'Dewi Lestari (Nonaktif)',   'email' => 'agen.inactive@dummy.test',  'status' => 'approved', 'active' => false, 'referral' => false],
            ['name' => 'H. Zulkifli Tanpa Jamaah',  'email' => 'agen.kosong@dummy.test',    'status' => 'approved', 'active' => true,  'referral' => false],
        ];

        $all = [];
        $referral = [];

        foreach ($definitions as $index => $def) {
            $user = User::create([
                'name' => $def['name'],
                'email' => $def['email'],
                'phone' => '62812' . str_pad((string) (30000000 + $index), 8, '0', STR_PAD_LEFT),
                'password' => Hash::make('password123'),
                'role' => 'agen',
                'gender' => $index % 2 === 0 ? 'laki-laki' : 'perempuan',
                'birth_place' => $this->faker->city(),
                'birth_date' => now()->subYears(35 + $index)->format('Y-m-d'),
                'address' => $this->faker->address(),
                'agent_code' => DummyDataCleaner::AGENT_CODE_PREFIX . str_pad((string) ($index + 1), 3, '0', STR_PAD_LEFT),
                'agent_status' => $def['status'],
                'agent_rejection_reason' => $def['status'] === 'rejected' ? 'Dokumen KTP tidak terbaca dan rekening agen tidak valid.' : null,
                'agent_approved_at' => in_array($def['status'], ['approved'], true) ? now()->subDays(90) : null,
                'agent_approved_by' => $def['status'] === 'approved' ? $admin->id : null,
                'is_active' => $def['active'],
                'email_verified_at' => now()->subDays(100),
            ]);

            $this->setModelTimestamps($user, now()->subDays(120));

            $all[] = $user;
            if ($def['referral']) {
                $referral[] = $user;
            }
        }

        return ['all' => $all, 'referral' => $referral];
    }

    /**
     * @return array<string,array{package:Package,variant:PackageVariant,prices:array<string,float>}>
     */
    private function createPackages(): array
    {
        $airlines = Airline::query()->where('status', 'aktif')->orderBy('id')->limit(3)->pluck('id')->all();
        $hotelMakkah = Hotel::query()->where('city', 'makkah')->orderBy('id')->first();
        $hotelMadinah = Hotel::query()->where('city', 'madinah')->orderBy('id')->first();

        $definitions = [
            'P1' => [
                'name' => '[DUMMY] Umrah Ramadan 1448',
                'departure' => now()->addDays(45),
                'duration' => 12,
                'price' => 32_000_000,
                'quota' => 30,
                'type' => 'umrah',
                'category' => 'Umrah Reguler',
            ],
            'P2' => [
                'name' => '[DUMMY] Umrah Hemat Syawal',
                'departure' => now()->addDays(60),
                'duration' => 9,
                'price' => 27_500_000,
                'quota' => 20,
                'type' => 'umrah',
                'category' => 'Umrah Hemat',
            ],
            'P3' => [
                'name' => '[DUMMY] Umrah Keberangkatan Lampau',
                'departure' => now()->subDays(60),
                'duration' => 10,
                'price' => 30_000_000,
                'quota' => 40,
                'type' => 'umrah',
                'category' => 'Umrah Reguler',
            ],
            'P4' => [
                'name' => '[DUMMY] Haji Mujamalah 2027',
                'departure' => now()->addDays(300),
                'duration' => 25,
                'price' => 85_000_000,
                'quota' => 80,
                'type' => 'haji',
                'category' => 'Haji Mujamalah',
            ],
            'P5' => [
                'name' => '[DUMMY] Umrah Tanpa Pendaftar',
                'departure' => now()->addDays(150),
                'duration' => 11,
                'price' => 35_000_000,
                'quota' => 25,
                'type' => 'umrah',
                'category' => 'Umrah Reguler',
            ],
        ];

        $result = [];

        foreach ($definitions as $key => $def) {
            $package = Package::create([
                'name' => $def['name'],
                'price' => $def['price'],
                'departure_date' => $def['departure']->format('Y-m-d'),
                'duration' => $def['duration'],
                'facilities' => 'Tiket pesawat, visa, hotel, makan 3x sehari, transportasi, muthawif, perlengkapan ibadah.',
                'quota' => $def['quota'],
                'status' => Package::STATUS_AKTIF,
                'package_type' => $def['type'],
                'category_label' => $def['category'],
                'description' => 'Paket dummy untuk pengujian laporan. Aman dihapus dengan php artisan dummy:clear.',
            ]);

            $variant = PackageVariant::create([
                'package_id' => $package->id,
                'name' => 'Reguler',
                'quota' => $def['quota'],
                'status' => PackageVariant::STATUS_AKTIF,
                'sort_order' => 1,
                'hotel_makkah_id' => $hotelMakkah?->id,
                'hotel_madinah_id' => $hotelMadinah?->id,
            ]);

            if (!empty($airlines)) {
                $variant->airlines()->sync($airlines);
            }

            $prices = [];
            foreach (['quad' => 1.0, 'triple' => 1.12, 'double' => 1.28] as $roomType => $multiplier) {
                $price = $this->roundMoney($def['price'] * $multiplier);

                PackageVariantPrice::create([
                    'package_variant_id' => $variant->id,
                    'room_type' => $roomType,
                    'normal_price' => $price,
                    'is_active' => true,
                ]);

                $prices[$roomType] = $price;
            }

            $result[$key] = [
                'package' => $package,
                'variant' => $variant,
                'prices' => $prices,
            ];
        }

        return $result;
    }

    /**
     * @param array<int,User> $referralAgents
     * @param array<string,array{package:Package,variant:PackageVariant,prices:array<string,float>}> $packages
     */
    private function createRegistrations(User $admin, array $referralAgents, array $packages): void
    {
        // Distribusi anggota: total 120 anggota untuk 80 pendaftaran.
        $memberCounts = array_fill(0, 80, 1);
        $memberCounts[0] = 6;
        $memberCounts[1] = 4;
        for ($i = 2; $i <= 8; $i++) {
            $memberCounts[$i] = 3;
        }
        for ($i = 9; $i <= 26; $i++) {
            $memberCounts[$i] = 2;
        }

        $statuses = array_merge(
            array_fill(0, 7, Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN),
            array_fill(0, 7, Registration::STATUS_MENUNGGU_PEMBAYARAN_DP),
            array_fill(0, 6, Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP),
            array_fill(0, 8, Registration::STATUS_JAMAAH),
            array_fill(0, 6, Registration::STATUS_CICILAN_PELUNASAN),
            array_fill(0, 3, Registration::STATUS_LUNAS),
            array_fill(0, 3, Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN),
            array_fill(0, 20, Registration::STATUS_DIBATALKAN),
            array_fill(0, 10, Registration::STATUS_BERANGKAT),
            array_fill(0, 10, Registration::STATUS_SELESAI),
        );

        // Sumber/atribusi: 35 referral agen, 10 legacy created_by agen,
        // 20 website langsung, 15 dibuat admin.
        $sources = [];
        $agentDistribution = array_merge(
            array_fill(0, 14, $referralAgents[0]->id),
            array_fill(0, 10, $referralAgents[1]->id),
            array_fill(0, 4, $referralAgents[2]->id),
            array_fill(0, 7, $referralAgents[3]->id),
        );
        foreach ($agentDistribution as $agentId) {
            $sources[] = ['type' => 'referral', 'agent_id' => $agentId, 'created_by' => $agentId];
        }
        $legacyAgents = [$referralAgents[0]->id, $referralAgents[1]->id, $referralAgents[2]->id];
        for ($i = 0; $i < 10; $i++) {
            $sources[] = ['type' => 'legacy', 'agent_id' => null, 'created_by' => $legacyAgents[$i % 3]];
        }
        for ($i = 0; $i < 20; $i++) {
            $sources[] = ['type' => 'website', 'agent_id' => null, 'created_by' => null];
        }
        for ($i = 0; $i < 15; $i++) {
            $sources[] = ['type' => 'admin', 'agent_id' => null, 'created_by' => $admin->id];
        }

        mt_srand(20261208);
        shuffle($statuses);
        shuffle($sources);

        // Sebar tanggal: hari ini, minggu ini, bulan ini, dan lintas tahun (12 bulan).
        $offsets = [0, 0, 0, 1, 2, 3, 4, 5, 6, 7, 10, 14];
        for ($i = 0; $i < 68; $i++) {
            $offsets[] = 20 + (int) round($i * (330 / 67));
        }

        // Bagi pendaftaran ke paket berdasarkan anggaran pax.
        $budgets = ['P1' => 27, 'P2' => 20, 'P3' => 12, 'P4' => 61];
        $packageKeys = ['P1', 'P2', 'P3', 'P4'];
        $packageFor = [];
        foreach ($memberCounts as $index => $pax) {
            $chosen = 'P4';
            foreach ($packageKeys as $key) {
                if ($budgets[$key] >= $pax) {
                    $chosen = $key;
                    break;
                }
            }
            $budgets[$chosen] -= $pax;
            $packageFor[$index] = $chosen;
        }

        $docScenarios = [
            'complete' => 'complete',
            'missing_visa' => 'missing_visa',
            'missing_passport' => 'missing_passport',
            'partial' => 'partial',
            'pending' => 'pending',
            'rejected' => 'rejected',
            'none' => 'none',
        ];

        DB::transaction(function () use ($admin, $memberCounts, $statuses, $sources, $offsets, $packageFor, $packages, $docScenarios) {
            foreach ($memberCounts as $i => $memberCount) {
                $createdAt = $this->registrationDate($offsets[$i]);
                $pax = $memberCount;
                $status = $statuses[$i];
                $source = $sources[$i];
                $packageKey = $packageFor[$i];
                $packageData = $packages[$packageKey];
                $roomType = ['quad', 'double', 'triple'][$i % 3];

                $pic = $this->createJamaahUser($i, $createdAt);

                $registration = Registration::create([
                    'user_id' => $pic->id,
                    'created_by' => $source['created_by'],
                    'agent_id' => $source['agent_id'],
                    'registration_source' => $source['type'] === 'referral' || $source['type'] === 'legacy' ? 'agen' : $source['type'],
                    'package_id' => $packageData['package']->id,
                    'package_variant_id' => $packageData['variant']->id,
                    'room_type' => $roomType,
                    'status' => $status,
                    'cancellation_status' => null,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                $this->setModelTimestamps($registration, $createdAt);

                $docScenario = $this->documentScenarioFor($status, $i, $docScenarios);
                $members = [];

                for ($j = 0; $j < $memberCount; $j++) {
                    $members[] = $this->createMember($registration, $i, $j, $pax, $docScenario, $admin, $createdAt, $status);
                }

                $unitPrice = $packageData['prices'][$roomType];
                $totalPrice = $unitPrice * $memberCount;
                $paymentScenario = $this->paymentScenarioFor($status, $i);

                $this->createInvoiceAndPayments(
                    $registration,
                    $pic,
                    $admin,
                    $totalPrice,
                    $paymentScenario,
                    $createdAt,
                    $status
                );

                if ($status === Registration::STATUS_DIBATALKAN) {
                    $this->createCancellation($registration, $pic, $admin, $i, $createdAt);
                }

                if ($i % 10 === 0) {
                    $this->command->info(sprintf(
                        '   [%02d/80] %s | %-12s | %s | %d pax',
                        $i + 1,
                        $registration->registration_number,
                        $source['type'],
                        $status,
                        $memberCount
                    ));
                }
            }
        });
    }

    private function createJamaahUser(int $index, Carbon $createdAt): User
    {
        $gender = $index % 2 === 0 ? 'laki-laki' : 'perempuan';
        $name = $this->specialNames[$index % count($this->specialNames)];

        if ($index % 3 === 0) {
            $name = $this->faker->name($gender);
        }

        $user = User::create([
            'name' => $name,
            'email' => 'jamaah' . ($index + 1) . DummyDataCleaner::EMAIL_SUFFIX,
            'phone' => '62813' . str_pad((string) (10000000 + $index), 8, '0', STR_PAD_LEFT),
            'password' => Hash::make('password123'),
            'role' => 'jamaah',
            'gender' => $gender,
            'birth_place' => $this->faker->city(),
            'birth_date' => now()->subYears(30 + ($index % 25))->format('Y-m-d'),
            'address' => $this->faker->address(),
            'is_active' => true,
            'email_verified_at' => $createdAt,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $this->setModelTimestamps($user, $createdAt);

        return $user;
    }

    private function createMember(
        Registration $registration,
        int $registrationIndex,
        int $memberIndex,
        int $pax,
        string $docScenario,
        User $admin,
        Carbon $createdAt,
        string $status
    ): RegistrationMember {
        $this->memberCounter++;
        $global = $this->memberCounter;

        $isAdult = $memberIndex === 0 || $memberIndex === 1;
        $gender = $memberIndex % 2 === 0 ? 'laki-laki' : 'perempuan';
        $isChild = !$isAdult;

        $name = $isChild
            ? $this->faker->firstName($gender) . ' ' . $this->faker->lastName()
            : $this->specialNames[($registrationIndex + $memberIndex) % count($this->specialNames)];

        if (!$isChild && ($registrationIndex + $memberIndex) % 4 !== 0) {
            $name = $this->faker->name($gender);
        }

        $maritalStatus = match (true) {
            $memberIndex === 1 => 'menikah',
            $memberIndex >= 2 => 'belum_menikah',
            default => $pax > 1 ? 'menikah' : ($registrationIndex % 2 === 0 ? 'menikah' : 'belum_menikah'),
        };

        $hasKtp = $isAdult && !($registrationIndex % 19 === 0 && $memberIndex === 0);
        $birthDate = $isChild
            ? now()->subYears(6 + ($global % 12))->subDays($global % 300)
            : now()->subYears(25 + ($global % 40))->subDays($global % 300);

        $relationship = match (true) {
            $memberIndex === 0 => 'diri_sendiri',
            $memberIndex === 1 => $gender === 'laki-laki' ? 'suami' : 'istri',
            $isChild => 'anak',
            default => 'saudara',
        };

        $passport = null;
        if (!in_array($docScenario, ['missing_passport', 'none'], true)) {
            if ($isAdult || $global % 2 === 0) {
                $passport = $this->fakePassport($global);
            }
        }

        $seatNumber = null;
        $seatEligible = !in_array($status, [Registration::STATUS_DIBATALKAN], true)
            && in_array($status, [
                Registration::STATUS_LUNAS,
                Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                Registration::STATUS_BERANGKAT,
                Registration::STATUS_SELESAI,
            ], true);

        if ($seatEligible && $global % 3 !== 0) {
            if (!$this->specialSeatUsed) {
                $seatNumber = '33A';
                $this->specialSeatUsed = true;
            } else {
                $seatNumber = str_pad((string) (10 + ($global % 30)), 2, '0', STR_PAD_LEFT) . ['A', 'B', 'C', 'D'][$global % 4];
            }
        }

        $member = RegistrationMember::create([
            'registration_id' => $registration->id,
            'name' => $name,
            'birth_place' => $this->faker->city(),
            'birth_date' => $birthDate->format('Y-m-d'),
            'gender' => $gender,
            'marital_status' => $maritalStatus,
            'nik' => str_pad((string) (3273000000000000 + $global), 16, '0', STR_PAD_LEFT),
            'address' => $this->faker->address(),
            'no_kk' => str_pad((string) (3273000000000000 + intdiv($global, 4)), 16, '0', STR_PAD_LEFT),
            'no_passport' => $passport,
            'seat_number' => $seatNumber,
            'relationship' => $relationship,
            'has_ktp' => $hasKtp,
            'document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
        ]);

        $this->setModelTimestamps($member, $createdAt);

        $this->createDocuments($member, $docScenario, $admin, $createdAt);

        return $member;
    }

    private function createDocuments(RegistrationMember $member, string $scenario, User $admin, Carbon $createdAt): void
    {
        if ($scenario === 'none') {
            $member->update(['document_status' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI]);
            return;
        }

        $hasKtp = (bool) $member->has_ktp;
        $isMarried = $member->marital_status === 'menikah';

        $codes = [];
        $codes[] = $hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR;
        $codes[] = DocumentType::CODE_KK;
        $codes[] = DocumentType::CODE_PASPOR;
        $codes[] = DocumentType::CODE_VISA;
        $codes[] = DocumentType::CODE_VAKSIN_MENINGITIS;
        $codes[] = DocumentType::CODE_PAS_FOTO;
        if ($isMarried) {
            $codes[] = DocumentType::CODE_BUKU_NIKAH;
        }

        if ($scenario === 'partial') {
            $codes = [$hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR, DocumentType::CODE_KK];
        } elseif ($scenario === 'missing_visa') {
            $codes = array_values(array_diff($codes, [DocumentType::CODE_VISA]));
        } elseif ($scenario === 'missing_passport') {
            $codes = array_values(array_diff($codes, [DocumentType::CODE_PASPOR]));
        }

        $hasRejected = false;
        $hasPending = false;

        foreach ($codes as $code) {
            $docType = $this->docTypes->get($code);
            if (!$docType) {
                continue;
            }

            $docStatus = JamaahDocument::STATUS_VALID;
            $rejectionReason = null;

            if ($scenario === 'pending' && in_array($code, [DocumentType::CODE_VISA, DocumentType::CODE_VAKSIN_MENINGITIS], true)) {
                $docStatus = JamaahDocument::STATUS_MENUNGGU_VERIFIKASI;
                $hasPending = true;
            }

            if ($scenario === 'rejected') {
                $rejectedCode = $hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR;
                if ($code === $rejectedCode || $code === DocumentType::CODE_VISA) {
                    $docStatus = JamaahDocument::STATUS_DITOLAK;
                    $rejectionReason = $code === DocumentType::CODE_VISA
                        ? 'Pemindaian visa buram dan tidak terbaca.'
                        : 'Dokumen identitas tidak terbaca dan terpotong.';
                    $hasRejected = true;
                }
            }

            $document = JamaahDocument::create([
                'registration_member_id' => $member->id,
                'document_type_id' => $docType->id,
                'file_path' => $this->dummyFile,
                'status' => $docStatus,
                'rejection_reason' => $rejectionReason,
                'verified_by' => $docStatus === JamaahDocument::STATUS_VALID ? $admin->id : null,
                'verified_at' => $docStatus === JamaahDocument::STATUS_VALID ? $createdAt->copy()->addDay() : null,
            ]);

            $this->setModelTimestamps($document, $createdAt);
        }

        $member->update([
            'document_status' => match (true) {
                $hasRejected => RegistrationMember::DOC_STATUS_DITOLAK,
                $hasPending => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
                default => RegistrationMember::DOC_STATUS_DISETUJUI,
            },
            'verified_by' => $hasRejected || $hasPending ? null : $admin->id,
            'verified_at' => $hasRejected || $hasPending ? null : $createdAt->copy()->addDay(),
            'rejection_reason' => $hasRejected ? 'Beberapa dokumen perlu diperbaiki.' : null,
        ]);
    }

    private function createInvoiceAndPayments(
        Registration $registration,
        User $pic,
        User $admin,
        float $totalPrice,
        string $scenario,
        Carbon $createdAt,
        string $status
    ): void {
        $dp = $this->roundMoney($totalPrice * 0.30);
        $remainingAfterDp = max(0, $totalPrice - $dp);

        $payments = [];
        $dueDate = $createdAt->copy()->addDays(30)->startOfDay();

        switch ($scenario) {
            case 'none':
                break;

            case 'pending_dp':
                $payments[] = ['dp', $dp, Payment::STATUS_MENUNGGU_VERIFIKASI, 1];
                break;

            case 'dp':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                break;

            case 'installment':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.25), Payment::STATUS_DISETUJUI, 15];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.20), Payment::STATUS_DISETUJUI, 30];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.10), Payment::STATUS_MENUNGGU_VERIFIKASI, 40];
                break;

            case 'lunas_one':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $remainingAfterDp, Payment::STATUS_DISETUJUI, 15];
                break;

            case 'lunas_many':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $part1 = $this->roundMoney($remainingAfterDp * 0.30);
                $part2 = $this->roundMoney($remainingAfterDp * 0.30);
                $part3 = max(0, $remainingAfterDp - $part1 - $part2);
                $payments[] = ['pelunasan', $part1, Payment::STATUS_DISETUJUI, 10];
                $payments[] = ['pelunasan', $part2, Payment::STATUS_DISETUJUI, 25];
                $payments[] = ['pelunasan', $part3, Payment::STATUS_DISETUJUI, 40];
                break;

            case 'overdue':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.20), Payment::STATUS_DISETUJUI, 10];
                $dueDate = now()->subDays(7)->startOfDay();
                break;

            case 'rejected':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.50), Payment::STATUS_DITOLAK, 7];
                break;

            case 'pending':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.50), Payment::STATUS_MENUNGGU_VERIFIKASI, 12];
                break;

            case 'overpay':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 1.15), Payment::STATUS_DISETUJUI, 15];
                break;

            case 'cancelled':
                $payments[] = ['dp', $dp, Payment::STATUS_DISETUJUI, 1];
                $payments[] = ['pelunasan', $this->roundMoney($remainingAfterDp * 0.25), Payment::STATUS_DISETUJUI, 10];
                break;
        }

        $totalPaid = 0.0;
        foreach ($payments as $payment) {
            if ($payment[2] === Payment::STATUS_DISETUJUI) {
                $totalPaid += $payment[1];
            }
        }

        $invoice = Invoice::create([
            'registration_id' => $registration->id,
            'total_price' => $totalPrice,
            'total_paid' => $totalPaid,
            'remaining_balance' => max(0, $totalPrice - $totalPaid),
            'due_date' => $dueDate,
            'created_at' => $createdAt,
            'updated_at' => $createdAt,
        ]);

        $this->setModelTimestamps($invoice, $createdAt);

        foreach ($payments as [$type, $amount, $paymentStatus, $dayOffset]) {
            $paymentDate = $createdAt->copy()->addDays($dayOffset);
            if ($paymentDate->greaterThan(now())) {
                $paymentDate = now()->copy()->subMinutes(10);
            }

            $receiptNumber = null;
            if ($paymentStatus === Payment::STATUS_DISETUJUI) {
                $receiptNumber = sprintf('KWT-%s-%05d', $paymentDate->format('Y'), $this->receiptCounter++);
            }

            $payment = Payment::create([
                'registration_id' => $registration->id,
                'type' => $type,
                'payment_method' => $type === Payment::TYPE_DP ? 'transfer' : 'transfer',
                'amount' => $amount,
                'proof_file' => $this->dummyFile,
                'status' => $paymentStatus,
                'receipt_number' => $receiptNumber,
                'rejection_reason' => $paymentStatus === Payment::STATUS_DITOLAK ? 'Nominal transfer tidak sesuai dengan tagihan.' : null,
                'rejected_by' => $paymentStatus === Payment::STATUS_DITOLAK ? $admin->id : null,
                'rejected_at' => $paymentStatus === Payment::STATUS_DITOLAK ? $paymentDate : null,
                'verified_by' => $paymentStatus === Payment::STATUS_DISETUJUI ? $admin->id : null,
                'verified_at' => $paymentStatus === Payment::STATUS_DISETUJUI ? $paymentDate : null,
                'uploaded_by' => $registration->created_by ?: $pic->id,
                'created_at' => $paymentDate,
                'updated_at' => $paymentDate,
            ]);

            $this->setModelTimestamps($payment, $paymentDate);
        }

        if ($status === Registration::STATUS_DIBATALKAN && $scenario !== 'cancelled') {
            // Tidak ada skenario khusus; pembayaran tetap tersimpan sebagai riwayat.
        }
    }

    private function createCancellation(
        Registration $registration,
        User $pic,
        User $admin,
        int $index,
        Carbon $createdAt
    ): void {
        $status = match ($index % 3) {
            0 => RegistrationCancellation::STATUS_APPROVED,
            1 => RegistrationCancellation::STATUS_PENDING,
            default => RegistrationCancellation::STATUS_REJECTED,
        };

        $feePercentage = 5;
        $totalPrice = (float) ($registration->invoice?->total_price ?? 0);
        $totalPaid = (float) ($registration->invoice?->total_paid ?? 0);
        $feeAmount = $totalPrice * ($feePercentage / 100);
        $requestedAt = $createdAt->copy()->addDays(20);

        $registration->update(['cancellation_status' => $status]);

        $cancellation = RegistrationCancellation::create([
            'registration_id' => $registration->id,
            'registration_member_id' => null,
            'user_id' => $pic->id,
            'reason' => 'Alasan keluarga mendadak sehingga tidak dapat melanjutkan keberangkatan.',
            'fee_amount' => $feeAmount,
            'fee_percentage' => $feePercentage,
            'refund_amount' => max(0, $totalPaid - $feeAmount),
            'category' => 'pembatalan_penuh',
            'status' => $status,
            'requested_at' => $requestedAt,
            'processed_by' => $status === RegistrationCancellation::STATUS_APPROVED ? $admin->id : null,
            'processed_at' => $status === RegistrationCancellation::STATUS_APPROVED ? $requestedAt->copy()->addDay() : null,
            'rejection_reason' => $status === RegistrationCancellation::STATUS_REJECTED ? 'Pembatalan ditolak karena melewati batas waktu.' : null,
            'rejected_by' => $status === RegistrationCancellation::STATUS_REJECTED ? $admin->id : null,
            'rejected_at' => $status === RegistrationCancellation::STATUS_REJECTED ? $requestedAt->copy()->addDay() : null,
            'created_at' => $requestedAt,
            'updated_at' => $requestedAt,
        ]);

        $this->setModelTimestamps($cancellation, $requestedAt);
    }

    /**
     * @param array<string,array{package:Package,variant:PackageVariant,prices:array<string,float>}> $packages
     */
    private function finalizePackageQuota(array $packages): void
    {
        foreach ($packages as $key => $data) {
            $activePax = RegistrationMember::query()
                ->whereHas('registration', function ($query) use ($data) {
                    $query->where('package_id', $data['package']->id)
                        ->where('status', '!=', Registration::STATUS_DIBATALKAN);
                })
                ->count();

            $quota = match ($key) {
                'P1' => $activePax + 2, // hampir penuh
                'P2' => max(1, $activePax), // penuh
                'P3' => 40,
                'P4' => 80,
                default => 25,
            };

            $data['package']->update(['quota' => $quota]);
            $data['variant']->update(['quota' => $quota]);
        }
    }

    private function documentScenarioFor(string $status, int $index, array $scenarios): string
    {
        $pool = match (true) {
            in_array($status, [Registration::STATUS_BERANGKAT, Registration::STATUS_SELESAI], true)
                => ['complete', 'complete', 'complete', 'missing_visa', 'complete', 'complete', 'missing_passport', 'complete', 'complete', 'complete'],
            in_array($status, [Registration::STATUS_LUNAS, Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN], true)
                => ['complete', 'complete', 'missing_visa', 'complete', 'missing_passport', 'partial'],
            in_array($status, [Registration::STATUS_JAMAAH, Registration::STATUS_CICILAN_PELUNASAN], true)
                => ['complete', 'missing_visa', 'partial', 'pending', 'rejected', 'none', 'complete'],
            default
                => ['partial', 'none', 'pending', 'partial', 'none', 'missing_visa', 'rejected'],
        };

        return $scenarios[$pool[$index % count($pool)]];
    }

    private function paymentScenarioFor(string $status, int $index): string
    {
        return match ($status) {
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP => 'pending_dp',
            Registration::STATUS_JAMAAH => ['overdue', 'rejected', 'pending', 'dp'][$index % 4],
            Registration::STATUS_CICILAN_PELUNASAN => 'installment',
            Registration::STATUS_LUNAS => 'lunas_one',
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN => 'lunas_many',
            Registration::STATUS_BERANGKAT => 'lunas_many',
            Registration::STATUS_SELESAI => 'overpay',
            Registration::STATUS_DIBATALKAN => 'cancelled',
            default => 'none',
        };
    }

    private function registrationDate(int $daysAgo): Carbon
    {
        $date = now()->subDays($daysAgo)->setTime(random_int(8, 20), random_int(0, 59));

        return $date->greaterThan(now()) ? now()->subMinutes(random_int(5, 120)) : $date;
    }

    private function roundMoney(float $value): float
    {
        return round($value / 1000) * 1000;
    }

    /**
     * Paksa created_at/updated_at tanpa memicu event model.
     */
    private function setModelTimestamps($model, Carbon $date): void
    {
        $model->timestamps = false;
        $model->forceFill([
            'created_at' => $date,
            'updated_at' => $date,
        ])->saveQuietly();
        $model->timestamps = true;
    }

    private function fakePassport(int $seed): string
    {
        return match ($seed % 4) {
            0 => 'A' . str_pad((string) ($seed % 10_000_000), 7, '0', STR_PAD_LEFT),
            1 => 'B0' . str_pad((string) ($seed % 1_000_000), 6, '0', STR_PAD_LEFT),
            2 => 'C' . str_pad((string) (10_000_000 + $seed), 8, '0', STR_PAD_LEFT),
            default => '0' . str_pad((string) ($seed % 100_000_000), 8, '0', STR_PAD_LEFT),
        };
    }

    private function ensurePlaceholderFile(): void
    {
        $disk = Storage::disk('public');
        if (!$disk->exists($this->dummyFile)) {
            $disk->put(
                $this->dummyFile,
                base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=')
            );
        }
    }

    private function printSummary(): void
    {
        $this->command->newLine();
        $this->command->info('════════ RINGKASAN DATA DUMMY ════════');

        $agentRows = User::query()
            ->where('agent_code', 'like', DummyDataCleaner::AGENT_CODE_PREFIX . '%')
            ->orderBy('agent_code')
            ->get()
            ->map(fn(User $agent) => [
                $agent->agent_code,
                $agent->name,
                $agent->agent_status,
                $agent->is_active ? 'aktif' : 'nonaktif',
            ])
            ->all();

        $this->command->table(['Agent Code', 'Nama', 'Status', 'Akun'], $agentRows);

        $sourceRows = Registration::query()
            ->selectRaw('registration_source, count(*) as total')
            ->groupBy('registration_source')
            ->orderBy('registration_source')
            ->get()
            ->map(fn($row) => [$row->registration_source, $row->total])
            ->all();
        $this->command->table(['Sumber Pendaftaran', 'Jumlah'], $sourceRows);

        $statusRows = Registration::query()
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->orderBy('status')
            ->get()
            ->map(fn($row) => [$row->status, $row->total])
            ->all();
        $this->command->table(['Status Pendaftaran', 'Jumlah'], $statusRows);

        $paidRows = [];
        $agents = User::query()
            ->where('agent_code', 'like', DummyDataCleaner::AGENT_CODE_PREFIX . '%')
            ->get();

        foreach ($agents as $agent) {
            $registrationCount = Registration::query()->where('agent_id', $agent->id)->count();
            $paid = (float) DB::table('invoices')
                ->join('registrations', 'registrations.id', '=', 'invoices.registration_id')
                ->where('registrations.agent_id', $agent->id)
                ->where('registrations.status', '!=', Registration::STATUS_DIBATALKAN)
                ->sum('invoices.total_paid');

            $paidRows[] = [$agent->agent_code . ' ' . $agent->name, $registrationCount, 'Rp ' . number_format($paid, 0, ',', '.')];
        }

        $directRegistrations = Registration::query()->whereNull('agent_id')->count();
        $directPaid = (float) DB::table('invoices')
            ->join('registrations', 'registrations.id', '=', 'invoices.registration_id')
            ->whereNull('registrations.agent_id')
            ->where('registrations.status', '!=', Registration::STATUS_DIBATALKAN)
            ->sum('invoices.total_paid');
        $paidRows[] = ['Langsung / Tanpa Agen', $directRegistrations, 'Rp ' . number_format($directPaid, 0, ',', '.')];

        $this->command->table(['Agen / Tanpa Agen', 'Pendaftaran', 'Pembayaran Terverifikasi'], $paidRows);

        // Kesiapan: aturan yang sama dengan tab Berkas & Kesiapan.
        $service = app(DocumentRequirementService::class);
        $ready = 0;
        $notReady = 0;

        RegistrationMember::query()
            ->whereHas('registration', fn($query) => $query->where('status', '!=', Registration::STATUS_DIBATALKAN))
            ->with(['registration.invoice', 'documents.documentType'])
            ->chunk(100, function ($members) use ($service, &$ready, &$notReady) {
                foreach ($members as $member) {
                    $invoice = $member->registration?->invoice;
                    $isPaid = $invoice && (float) $invoice->remaining_balance <= 0;
                    $isComplete = $service->isStageOneComplete($member) && $service->isStageSevenComplete($member);

                    if ($isPaid && $isComplete) {
                        $ready++;
                    } else {
                        $notReady++;
                    }
                }
            });

        $this->command->table(['Kesiapan Berkas (non-batal)', 'Jumlah'], [
            ['Siap', $ready],
            ['Belum siap', $notReady],
        ]);

        $this->command->newLine();
        $this->command->line('Catatan: angka per agen mengikuti atribusi registrations.agent_id (sama seperti Rekap per Agen).');
        $this->command->line('Gunakan filter Rentang Kustom 12 bulan terakhir agar angka ringkasan cocok dengan tab laporan.');
        $this->command->line('Hapus data dummy dengan: php artisan dummy:clear');
    }
}
