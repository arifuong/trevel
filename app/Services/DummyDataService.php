<?php

namespace App\Services;

use App\Models\Airline;
use App\Models\DocumentType;
use App\Models\DocumentVerificationHistory;
use App\Models\Hotel;
use App\Models\Invoice;
use App\Models\JamaahDocument;
use App\Models\Package;
use App\Models\PackageVariant;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Generator data dummy untuk kebutuhan testing/simulasi (khusus admin).
 *
 * Prinsip keamanan:
 * - Semua data yang dibuat ditandai kolom `is_dummy = true` pada tabel induk
 *   maupun tabel turunannya.
 * - Semua penghapusan hanya berdasarkan flag `is_dummy = true`.
 * - Fitur dinonaktifkan pada environment production.
 * - Setiap unit data dibuat dalam transaksi database agar tidak ada data setengah jadi.
 */
class DummyDataService
{
    public const EMAIL_DOMAIN = 'dummy-jamaah.test';
    public const PACKAGE_COUNTS = [10, 25, 50];
    public const JAMAHA_COUNTS = [10, 25, 50, 100];

    private const DOC_TYPE_DEFINITIONS = [
        'KTP' => ['name' => 'KTP (Kartu Tanda Penduduk)', 'phase' => 'awal', 'blocking_stage' => 'tahap_1', 'is_required' => true, 'allowed_mimes' => 'jpg,jpeg,png,webp'],
        'KK' => ['name' => 'Kartu Keluarga (KK)', 'phase' => 'awal', 'blocking_stage' => 'tahap_1', 'is_required' => true, 'allowed_mimes' => 'jpg,jpeg,png,webp'],
        'PASPOR' => ['name' => 'Buku Paspor', 'phase' => 'awal', 'blocking_stage' => 'tahap_7', 'is_required' => false, 'allowed_mimes' => 'jpg,jpeg,png,webp'],
        'BUKU_NIKAH' => ['name' => 'Buku Nikah', 'phase' => 'awal', 'blocking_stage' => 'tahap_7', 'is_required' => false, 'allowed_mimes' => 'jpg,jpeg,png,webp'],
        'AKTA_LAHIR' => ['name' => 'Akta Kelahiran', 'phase' => 'awal', 'blocking_stage' => 'tahap_1', 'is_required' => false, 'allowed_mimes' => 'jpg,jpeg,png,webp'],
        'IJAZAH' => ['name' => 'Ijazah (Pengganti Akta Kelahiran)', 'phase' => 'awal', 'blocking_stage' => 'tahap_1', 'is_required' => false, 'allowed_mimes' => 'jpg,jpeg,png,webp,pdf'],
        'VISA' => ['name' => 'Visa Umrah', 'phase' => 'keberangkatan', 'blocking_stage' => 'tahap_7', 'is_required' => true, 'allowed_mimes' => 'jpg,jpeg,png,webp,pdf'],
        'VAKSIN_MENINGITIS' => ['name' => 'Sertifikat Vaksin Meningitis', 'phase' => 'keberangkatan', 'blocking_stage' => 'tahap_7', 'is_required' => true, 'allowed_mimes' => 'jpg,jpeg,png,webp,pdf'],
        'PAS_FOTO' => ['name' => 'Pas Foto', 'phase' => 'keberangkatan', 'blocking_stage' => 'tahap_7', 'is_required' => true, 'allowed_mimes' => 'jpg,jpeg,png,webp'],
    ];

    private const PACKAGE_BLUEPRINTS = [
        ['category' => 'Umrah Reguler', 'price' => 28500000, 'durations' => [9, 12], 'quota' => [20, 40], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 4, Visa umrah, Asuransi perjalanan, Makan 3x sehari, Bus AC, Muthawif, Perlengkapan umrah'],
        ['category' => 'Umrah VIP', 'price' => 52500000, 'durations' => [9, 10], 'quota' => [12, 24], 'facilities' => 'Tiket pesawat PP kelas bisnis, Hotel Makkah & Madinah bintang 5 dekat Haram, Visa umrah, Asuransi perjalanan, Makan 3x sehari, Bus VIP, Muthawif privat, Perlengkapan umrah premium'],
        ['category' => 'Umrah Plus Turki', 'price' => 46500000, 'durations' => [14, 16], 'quota' => [15, 30], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 4, Hotel Turki bintang 4, Visa umrah & Turki, Asuransi perjalanan, Makan 3x sehari, Bus AC, Muthawif, Tour Istanbul & Bursa'],
        ['category' => 'Umrah Plus Dubai', 'price' => 44500000, 'durations' => [12, 14], 'quota' => [15, 30], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 4, Hotel Dubai bintang 4, Visa umrah & UAE, Asuransi perjalanan, Makan 3x sehari, Bus AC, Muthawif, City tour Dubai'],
        ['category' => 'Umrah Ramadhan', 'price' => 42500000, 'durations' => [12, 15], 'quota' => [20, 45], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 4, Visa umrah, Asuransi perjalanan, Makan 3x sehari, Bus AC, Muthawif, Perlengkapan umrah, Sahur & iftar'],
        ['category' => 'Umrah Akhir Tahun', 'price' => 36500000, 'durations' => [9, 12], 'quota' => [20, 40], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 4, Visa umrah, Asuransi perjalanan, Makan 3x sehari, Bus AC, Muthawif, Perlengkapan umrah'],
        ['category' => 'Umrah Promo', 'price' => 24500000, 'durations' => [9, 10], 'quota' => [25, 45], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 3, Visa umrah, Asuransi perjalanan, Makan 2x sehari, Bus AC, Muthawif'],
        ['category' => 'Umrah Keluarga', 'price' => 31500000, 'durations' => [10, 12], 'quota' => [24, 40], 'facilities' => 'Tiket pesawat PP, Hotel Makkah & Madinah bintang 4 kamar keluarga, Visa umrah, Asuransi perjalanan, Makan 3x sehari, Bus AC, Muthawif, Perlengkapan umrah anak'],
    ];

    private const HOTELS_MAKKAH = [
        ['name' => 'Hotel Darul Iman Makkah', 'star' => '5', 'distance' => '150 m dari Masjidil Haram'],
        ['name' => 'Hotel Safwa Al Maqam', 'star' => '4', 'distance' => '350 m dari Masjidil Haram'],
        ['name' => 'Hotel Nusuk Grand Makkah', 'star' => '3', 'distance' => '600 m dari Masjidil Haram'],
    ];

    private const HOTELS_MADINAH = [
        ['name' => 'Hotel Rawdah Iman Madinah', 'star' => '5', 'distance' => '200 m dari Masjid Nabawi'],
        ['name' => 'Hotel Taibah Nusuk', 'star' => '4', 'distance' => '400 m dari Masjid Nabawi'],
        ['name' => 'Hotel Quba Grand Madinah', 'star' => '3', 'distance' => '650 m dari Masjid Nabawi'],
    ];

    private const AIRLINES = [
        ['name' => 'Saudia', 'code' => 'SV'],
        ['name' => 'Emirates', 'code' => 'EK'],
        ['name' => 'Garuda Indonesia', 'code' => 'GA'],
        ['name' => 'Etihad Airways', 'code' => 'EY'],
    ];

    private const MALE_NAMES = [
        'Ahmad', 'Muhammad', 'Abdul', 'Budi', 'Bambang', 'Hendra', 'Fajar', 'Rizki', 'Dimas', 'Arif',
        'Wahyu', 'Agus', 'Slamet', 'Joko', 'Hasan', 'Rahmat', 'Imam', 'Yusuf', 'Ibrahim', 'Rudi',
        'Dedi', 'Asep', 'Fahri', 'Gilang', 'Ilham', 'Lutfi', 'Naufal', 'Rangga', 'Surya', 'Taufik',
    ];

    private const FEMALE_NAMES = [
        'Siti', 'Nur', 'Aisyah', 'Fatimah', 'Dewi', 'Sri', 'Ratna', 'Fitri', 'Indah', 'Maya',
        'Rina', 'Yuni', 'Wening', 'Lestari', 'Kartika', 'Melati', 'Anisa', 'Hafiza', 'Salma', 'Zulfa',
        'Dian', 'Eka', 'Putri', 'Safira', 'Tiara', 'Utami', 'Widya', 'Yasmin', 'Zahra', 'Aminah',
    ];

    private const LAST_NAMES = [
        'Pratama', 'Saputra', 'Hidayat', 'Kurniawan', 'Setiawan', 'Wijaya', 'Santoso', 'Nugroho', 'Siregar', 'Harahap',
        'Nasution', 'Ramadhan', 'Firmansyah', 'Maulana', 'Hakim', 'Syahputra', 'Lubis', 'Permana', 'Suryadi', 'Wibowo',
        'Rahmawati', 'Lestari', 'Safitri', 'Anggraini', 'Wulandari', 'Puspitasari', 'Kusuma', 'Utomo', 'Sembiring', 'Tanjung',
    ];

    private const CITIES = [
        'Bandung', 'Bekasi', 'Bogor', 'Cirebon', 'Depok', 'Garut', 'Jakarta Selatan', 'Karawang', 'Sukabumi', 'Tasikmalaya',
        'Semarang', 'Solo', 'Yogyakarta', 'Surabaya', 'Malang', 'Sidoarjo', 'Medan', 'Palembang', 'Makassar', 'Denpasar',
    ];

    private const STREETS = [
        'Jl. Merdeka', 'Jl. Sudirman', 'Jl. Ahmad Yani', 'Jl. Diponegoro', 'Jl. Cendrawasih', 'Jl. Melati', 'Jl. Kenanga',
        'Jl. Mawar', 'Jl. Anggrek', 'Jl. Flamboyan', 'Jl. Pahlawan', 'Jl. Kartini', 'Jl. Sisingamangaraja', 'Jl. Teuku Umar',
    ];

    private const DISTRICTS = ['Coblong', 'Cidadap', 'Sukajadi', 'Mekarwangi', 'Cicendo', 'Regol', 'Lengkong', 'Antapani', 'Kiaracondong', 'Margahayu'];

    private const OCCUPATIONS = [
        'Karyawan Swasta', 'Wiraswasta', 'PNS', 'Guru', 'Dosen', 'Dokter', 'Perawat', 'Pedagang', 'Petani', 'Nelayan',
        'Buruh', 'Sopir', 'Karyawan BUMN', 'Ibu Rumah Tangga', 'Mahasiswa', 'Pensiunan', 'TNI/Polri', 'Konsultan', 'Arsitek', 'Notaris',
    ];

    private const MARITAL_STATUSES = ['menikah', 'belum_menikah', 'menikah', 'menikah', 'cerai_hidup', 'cerai_mati'];

    /**
     * Statistik data dummy yang saat ini tersimpan.
     *
     * @return array<string, int>
     */
    public function stats(): array
    {
        return [
            'packages' => Package::where('is_dummy', true)->count(),
            'variants' => PackageVariant::where('is_dummy', true)->count(),
            'hotels' => Hotel::where('is_dummy', true)->count(),
            'airlines' => Airline::where('is_dummy', true)->count(),
            'registrations' => Registration::where('is_dummy', true)->count(),
            'jamaah' => RegistrationMember::where('is_dummy', true)->count(),
            'payments' => Payment::where('is_dummy', true)->count(),
            'documents' => JamaahDocument::where('is_dummy', true)->count(),
            'invoices' => Invoice::where('is_dummy', true)->count(),
            'users' => User::where('is_dummy', true)->count(),
        ];
    }

    /**
     * Generate paket dummy beserta varian, harga kamar, include/exclude, hotel,
     * maskapai, dan relasi kuota.
     *
     * @return array{created: int, failed: int, relations: int, duration_ms: float, errors: array<int, string>, skipped: int}
     */
    public function generatePackages(int $count): array
    {
        $this->guardEnvironment();

        $started = microtime(true);
        $created = 0;
        $failed = 0;
        $relations = 0;
        $errors = [];

        $masters = $this->ensureMasters();
        $relations += $masters['created'];

        for ($i = 0; $i < $count; $i++) {
            try {
                $result = DB::transaction(fn () => $this->createDummyPackage($masters));
                $created++;
                $relations += $result['relations'];
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = 'Paket #' . ($i + 1) . ': ' . $this->safeMessage($e);
                report($e);
            }
        }

        return [
            'created' => $created,
            'failed' => $failed,
            'relations' => $relations,
            'duration_ms' => round((microtime(true) - $started) * 1000, 1),
            'errors' => array_slice($errors, 0, 5),
            'skipped' => 0,
        ];
    }

    /**
     * Generate pendaftaran jamaah dummy lengkap dengan anggota, dokumen,
     * invoice, pembayaran, verifikasi, dan pembatalan (jika skenario).
     *
     * @return array{created: int, failed: int, relations: int, duration_ms: float, errors: array<int, string>, skipped: int}
     */
    public function generateJamaah(int $count): array
    {
        $this->guardEnvironment();

        $started = microtime(true);
        $created = 0;
        $failed = 0;
        $relations = 0;
        $errors = [];

        $packages = Package::where('is_dummy', true)
            ->with(['variants.prices'])
            ->get()
            ->filter(fn (Package $p) => $p->variants->isNotEmpty())
            ->values();

        if ($packages->isEmpty()) {
            throw new RuntimeException('Belum ada paket dummy. Silakan generate paket dummy terlebih dahulu.');
        }

        $completedPackages = $packages->filter(fn (Package $p) => $p->departure_date && $p->departure_date->isPast())->values();
        $upcomingPackages = $packages
            ->filter(fn (Package $p) => in_array($p->status, [Package::STATUS_AKTIF, Package::STATUS_SOLD_OUT], true)
                && (!$p->departure_date || !$p->departure_date->isPast()))
            ->values();

        $docTypes = $this->ensureDocumentTypes();
        $admin = auth()->user() ?? User::whereIn('role', ['admin', 'super_admin'])->first();

        $scenarioKeys = array_keys($this->scenarios());
        $queue = $this->scenarioQueue($scenarioKeys, $count);

        for ($i = 0; $i < $count; $i++) {
            try {
                $result = DB::transaction(function () use ($queue, $i, $docTypes, $admin, $completedPackages, $upcomingPackages) {
                    return $this->createDummyRegistration(
                        $queue[$i],
                        $docTypes,
                        $admin,
                        $completedPackages,
                        $upcomingPackages,
                    );
                });
                $created++;
                $relations += $result['relations'];
            } catch (\Throwable $e) {
                $failed++;
                $errors[] = 'Jamaah #' . ($i + 1) . ': ' . $this->safeMessage($e);
                report($e);
            }
        }

        return [
            'created' => $created,
            'failed' => $failed,
            'relations' => $relations,
            'duration_ms' => round((microtime(true) - $started) * 1000, 1),
            'errors' => array_slice($errors, 0, 5),
            'skipped' => 0,
        ];
    }

    /**
     * Hapus hanya paket dummy (dan master hotel/maskapai dummy yang tidak dipakai
     * data non-dummy). Paket dummy yang masih punya pendaftaran apa pun dilewati.
     *
     * @return array{created: int, failed: int, relations: int, duration_ms: float, errors: array<int, string>, skipped: int}
     */
    public function deleteDummyPackages(): array
    {
        $this->guardEnvironment();

        $started = microtime(true);
        $deleted = 0;
        $skipped = 0;
        $relations = 0;
        $errors = [];

        $packages = Package::where('is_dummy', true)->get();

        foreach ($packages as $package) {
            try {
                if (Registration::where('package_id', $package->id)->exists()) {
                    $skipped++;
                    continue;
                }

                $relations += $package->variants()->count();
                DB::transaction(fn () => $package->delete());
                $deleted++;
            } catch (\Throwable $e) {
                $errors[] = $this->safeMessage($e);
                report($e);
            }
        }

        $relations += $this->cleanupDummyMasters();

        return [
            'created' => $deleted,
            'failed' => count($errors),
            'relations' => $relations,
            'duration_ms' => round((microtime(true) - $started) * 1000, 1),
            'errors' => array_slice($errors, 0, 5),
            'skipped' => $skipped,
        ];
    }

    /**
     * Hapus hanya pendaftaran, anggota, dokumen, pembayaran, invoice, dan akun
     * jamaah dummy (is_dummy = true). Data asli tidak tersentuh.
     *
     * @return array{created: int, failed: int, relations: int, duration_ms: float, errors: array<int, string>, skipped: int}
     */
    public function deleteDummyJamaah(): array
    {
        $this->guardEnvironment();

        $started = microtime(true);
        $errors = [];
        $deleted = 0;
        $relations = 0;

        DB::beginTransaction();

        try {
            // Dokumen & pembayaran dummy dihapus lewat model agar file fisik ikut terhapus.
            foreach (JamaahDocument::where('is_dummy', true)->get() as $doc) {
                $relations++;
                $doc->delete();
            }

            foreach (Payment::where('is_dummy', true)->get() as $payment) {
                $relations++;
                $payment->delete();
            }

            $registrationIds = Registration::where('is_dummy', true)->pluck('id');

            if ($registrationIds->isNotEmpty()) {
                $relations += RegistrationCancellation::whereIn('registration_id', $registrationIds)->delete();
                $relations += Invoice::whereIn('registration_id', $registrationIds)->where('is_dummy', true)->delete();
            }

            foreach (RegistrationMember::where('is_dummy', true)->get() as $member) {
                $member->verificationHistories()->delete();
                $member->delete();
                $relations++;
            }

            $relations += DocumentVerificationHistory::where('is_dummy', true)->delete();
            $relations += RegistrationCancellation::where('is_dummy', true)->delete();

            $deleted = Registration::where('is_dummy', true)->delete();

            User::where('is_dummy', true)->delete();

            // Sisa baris dummy yang mungkin yatim tetap dibersihkan berdasarkan flag.
            JamaahDocument::where('is_dummy', true)->get()->each->delete();
            Payment::where('is_dummy', true)->get()->each->delete();
            Invoice::where('is_dummy', true)->delete();

            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            $errors[] = $this->safeMessage($e);
            report($e);
        }

        return [
            'created' => $deleted,
            'failed' => count($errors),
            'relations' => $relations,
            'duration_ms' => round((microtime(true) - $started) * 1000, 1),
            'errors' => $errors,
            'skipped' => 0,
        ];
    }

    /**
     * Hapus seluruh data dummy (jamaah dulu, lalu paket) agar tidak melanggar FK.
     *
     * @return array{created: int, failed: int, relations: int, duration_ms: float, errors: array<int, string>, skipped: int}
     */
    public function deleteAllDummy(): array
    {
        $this->guardEnvironment();

        $started = microtime(true);

        $jamaah = $this->deleteDummyJamaah();
        $packages = $this->deleteDummyPackages();

        return [
            'created' => $jamaah['created'] + $packages['created'],
            'failed' => $jamaah['failed'] + $packages['failed'],
            'relations' => $jamaah['relations'] + $packages['relations'],
            'duration_ms' => round((microtime(true) - $started) * 1000, 1),
            'errors' => array_merge($jamaah['errors'], $packages['errors']),
            'skipped' => $packages['skipped'],
        ];
    }

    // -------------------------------------------------------------------------
    // Internals: masters, packages
    // -------------------------------------------------------------------------

    private function guardEnvironment(): void
    {
        if (app()->environment('production')) {
            throw new RuntimeException('Fitur Generate Data Dummy dinonaktifkan pada lingkungan production.');
        }
    }

    /**
     * Pastikan master hotel & maskapai dummy tersedia (idempotent).
     *
     * @return array{hotels: array{makkah: array<int, Hotel>, madinah: array<int, Hotel>}, airlines: array<int, Airline>, created: int}
     */
    private function ensureMasters(): array
    {
        $created = 0;

        $createHotel = function (array $data, string $city) use (&$created): Hotel {
            $slug = 'dummy-' . $city . '-' . Str::slug($data['name']);
            $hotel = Hotel::where('slug', $slug)->first();

            if (!$hotel) {
                $hotel = Hotel::create([
                    'name' => $data['name'],
                    'slug' => $slug,
                    'city' => $city,
                    'star_rating' => $data['star'],
                    'description' => 'Hotel dummy untuk simulasi paket perjalanan.',
                    'address' => $city === 'makkah' ? 'Makkah, Arab Saudi' : 'Madinah, Arab Saudi',
                    'distance_to_haram' => $data['distance'],
                    'status' => 'aktif',
                    'is_dummy' => true,
                ]);
                $created++;
            }

            return $hotel;
        };

        $hotelsMakkah = array_map(fn ($h) => $createHotel($h, 'makkah'), self::HOTELS_MAKKAH);
        $hotelsMadinah = array_map(fn ($h) => $createHotel($h, 'madinah'), self::HOTELS_MADINAH);

        $airlines = [];
        foreach (self::AIRLINES as $index => $airline) {
            $slug = Str::slug($airline['name']);
            $record = Airline::where('slug', $slug)->first();
            if (!$record) {
                $record = Airline::create([
                    'name' => $airline['name'],
                    'slug' => $slug,
                    'code' => $airline['code'],
                    'status' => 'aktif',
                    'sort_order' => $index,
                    'is_dummy' => true,
                ]);
                $created++;
            }
            $airlines[] = $record;
        }

        return [
            'hotels' => ['makkah' => $hotelsMakkah, 'madinah' => $hotelsMadinah],
            'airlines' => $airlines,
            'created' => $created,
        ];
    }

    /**
     * @param  array{hotels: array{makkah: array<int, Hotel>, madinah: array<int, Hotel>}, airlines: array<int, Airline>, created: int}  $masters
     * @return array{package: Package, relations: int}
     */
    private function createDummyPackage(array $masters): array
    {
        $blueprint = self::PACKAGE_BLUEPRINTS[array_rand(self::PACKAGE_BLUEPRINTS)];
        $relations = 0;

        $duration = $blueprint['durations'][array_rand($blueprint['durations'])];
        $quota = random_int($blueprint['quota'][0], $blueprint['quota'][1]);

        // 20% paket sudah berangkat (nonaktif), 15% penuh, sisanya aktif.
        $roll = random_int(1, 100);
        if ($roll <= 20) {
            $status = Package::STATUS_NONAKTIF;
            $departure = Carbon::now()->subDays(random_int(20, 180))->startOfDay();
        } elseif ($roll <= 35) {
            $status = Package::STATUS_SOLD_OUT;
            $departure = Carbon::now()->addDays(random_int(20, 300))->startOfDay();
            $quota = random_int(6, 15);
        } else {
            $status = Package::STATUS_AKTIF;
            $departure = Carbon::now()->addDays(random_int(25, 400))->startOfDay();
        }

        $monthLabel = $departure->translatedFormat('F Y');
        $name = sprintf('Paket %s %d Hari — %s', $blueprint['category'], $duration, $monthLabel);

        $basePrice = (int) round(($blueprint['price'] * (1 + random_int(-8, 12) / 100)) / 500000) * 500000;
        $basePrice = max(15000000, $basePrice);

        $package = Package::create([
            'name' => $name,
            'description' => sprintf(
                'Paket %s selama %d hari dengan keberangkatan %s. Kuota terbatas %d jamaah. Data dummy untuk pengujian.',
                $blueprint['category'],
                $duration,
                $departure->translatedFormat('d F Y'),
                $quota
            ),
            'price' => $basePrice,
            'departure_date' => $departure->toDateString(),
            'duration' => $duration,
            'facilities' => $blueprint['facilities'],
            'quota' => $quota,
            'status' => $status,
            'package_type' => 'umrah',
            'category_label' => $blueprint['category'],
            'is_dummy' => true,
        ]);

        $includes = array_filter(array_map('trim', explode(',', $blueprint['facilities'])));
        foreach (array_values($includes) as $index => $item) {
            $package->includes()->create(['item' => $item, 'sort_order' => $index]);
            $relations++;
        }

        $excludes = ['Biaya pembuatan paspor', 'Vaksin meningitis di luar paket', 'Pengeluaran pribadi', 'Tipping muthawif di luar ketentuan'];
        foreach ($excludes as $index => $item) {
            $package->excludes()->create(['item' => $item, 'sort_order' => $index]);
            $relations++;
        }

        $variant = PackageVariant::create([
            'package_id' => $package->id,
            'name' => $blueprint['category'] . ' ' . $duration . ' Hari',
            'description' => 'Varian utama paket ' . $blueprint['category'] . '.',
            'quota' => $quota,
            'status' => $status === Package::STATUS_NONAKTIF ? PackageVariant::STATUS_NONAKTIF : ($status === Package::STATUS_SOLD_OUT ? PackageVariant::STATUS_SOLD_OUT : PackageVariant::STATUS_AKTIF),
            'sort_order' => 0,
            'hotel_makkah_id' => $masters['hotels']['makkah'][array_rand($masters['hotels']['makkah'])]->id,
            'hotel_madinah_id' => $masters['hotels']['madinah'][array_rand($masters['hotels']['madinah'])]->id,
            'is_dummy' => true,
        ]);
        $relations++;

        $airline = $masters['airlines'][array_rand($masters['airlines'])];
        $variant->airlines()->attach($airline->id, ['sort_order' => 0]);
        $relations++;

        $roomPrices = [
            'quad' => $basePrice,
            'triple' => $basePrice + 2500000,
            'double' => $basePrice + 5000000,
        ];

        $roomIndex = 0;
        foreach ($roomPrices as $roomType => $roomPrice) {
            $promo = random_int(1, 100) <= 35
                ? (int) round(($roomPrice * 0.95) / 100000) * 100000
                : null;

            $variant->prices()->create([
                'room_type' => $roomType,
                'normal_price' => $roomPrice,
                'promo_price' => $promo,
                'is_active' => true,
                'sort_order' => $roomIndex++,
            ]);
            $relations++;
        }

        return ['package' => $package, 'relations' => $relations];
    }

    /**
     * Hapus master hotel/maskapai dummy yang tidak lagi direferensikan.
     */
    private function cleanupDummyMasters(): int
    {
        $removed = 0;

        foreach (Hotel::where('is_dummy', true)->get() as $hotel) {
            $used = PackageVariant::where('hotel_makkah_id', $hotel->id)
                ->orWhere('hotel_madinah_id', $hotel->id)
                ->exists();

            if (!$used) {
                $hotel->delete();
                $removed++;
            }
        }

        foreach (Airline::where('is_dummy', true)->get() as $airline) {
            $used = DB::table('airline_package_variant')->where('airline_id', $airline->id)->exists();
            if (!$used) {
                $airline->delete();
                $removed++;
            }
        }

        return $removed;
    }

    // -------------------------------------------------------------------------
    // Internals: jamaah scenarios
    // -------------------------------------------------------------------------

    /**
     * Definisi skenario kondisi pendaftaran yang dipetakan ke status resmi aplikasi.
     *
     * @return array<string, array{status: string, docs: string, payment: string, member_doc: string, seat?: bool, cancel?: bool}>
     */
    private function scenarios(): array
    {
        return [
            'pendaftaran_baru' => [
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'docs' => 'pending_initial',
                'payment' => 'none',
                'member_doc' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
            ],
            'menunggu_verifikasi' => [
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'docs' => 'pending_all',
                'payment' => 'none',
                'member_doc' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
            ],
            'dokumen_belum_lengkap' => [
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'docs' => 'partial',
                'payment' => 'none',
                'member_doc' => RegistrationMember::DOC_STATUS_MENUNGGU_VERIFIKASI,
            ],
            'dokumen_ditolak' => [
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                'docs' => 'rejected',
                'payment' => 'rejected_dp',
                'member_doc' => RegistrationMember::DOC_STATUS_DITOLAK,
            ],
            'terverifikasi' => [
                'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                'docs' => 'complete_a',
                'payment' => 'none',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'dokumen_lengkap' => [
                'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                'docs' => 'complete_all',
                'payment' => 'none',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'menunggu_pembayaran' => [
                'status' => Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                'docs' => 'complete_a',
                'payment' => 'none',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'dp_menunggu_konfirmasi' => [
                'status' => Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
                'docs' => 'complete_a',
                'payment' => 'dp_pending',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'dp_dibayar' => [
                'status' => Registration::STATUS_JAMAAH,
                'docs' => 'complete_a',
                'payment' => 'dp_approved',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'cicilan' => [
                'status' => Registration::STATUS_CICILAN_PELUNASAN,
                'docs' => 'complete_a',
                'payment' => 'dp_installment',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'hampir_lunas' => [
                'status' => Registration::STATUS_CICILAN_PELUNASAN,
                'docs' => 'complete_a',
                'payment' => 'near_full',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'lunas' => [
                'status' => Registration::STATUS_LUNAS,
                'docs' => 'complete_a',
                'payment' => 'full',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'menunggu_kelengkapan' => [
                'status' => Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                'docs' => 'departure_partial',
                'payment' => 'full',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
            ],
            'siap_berangkat' => [
                'status' => Registration::STATUS_BERANGKAT,
                'docs' => 'complete_all',
                'payment' => 'full',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
                'seat' => true,
            ],
            'sudah_berangkat' => [
                'status' => Registration::STATUS_BERANGKAT,
                'docs' => 'complete_all',
                'payment' => 'full',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
                'seat' => true,
            ],
            'selesai' => [
                'status' => Registration::STATUS_SELESAI,
                'docs' => 'complete_all',
                'payment' => 'full',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
                'seat' => true,
            ],
            'dibatalkan' => [
                'status' => Registration::STATUS_DIBATALKAN,
                'docs' => 'departure_partial',
                'payment' => 'dp_approved',
                'member_doc' => RegistrationMember::DOC_STATUS_DISETUJUI,
                'cancel' => true,
            ],
        ];
    }

    /**
     * Susun antrean skenario acak namun tetap menjamin variasi merata.
     *
     * @param  array<int, string>  $keys
     * @return array<int, string>
     */
    private function scenarioQueue(array $keys, int $count): array
    {
        $queue = [];

        while (count($queue) < $count) {
            $batch = $keys;
            shuffle($batch);
            $queue = array_merge($queue, $batch);
        }

        return array_slice($queue, 0, $count);
    }

    /**
     * @param  array<string, DocumentType>  $docTypes
     * @param  \Illuminate\Support\Collection<int, Package>  $completedPackages
     * @param  \Illuminate\Support\Collection<int, Package>  $upcomingPackages
     * @return array{registration: Registration, relations: int}
     */
    private function createDummyRegistration(
        string $scenarioKey,
        array $docTypes,
        ?User $admin,
        $completedPackages,
        $upcomingPackages
    ): array {
        $scenario = $this->scenarios()[$scenarioKey];
        $relations = 0;

        $isCompleted = in_array($scenarioKey, ['siap_berangkat', 'sudah_berangkat', 'selesai'], true);

        $packagePool = $isCompleted && $completedPackages->isNotEmpty() ? $completedPackages : $upcomingPackages;
        if ($packagePool->isEmpty()) {
            $packagePool = $completedPackages->isNotEmpty() ? $completedPackages : $upcomingPackages;
        }

        /** @var Package $package */
        $package = $packagePool->random();
        /** @var PackageVariant $variant */
        $variant = $package->variants->random();
        $roomType = $this->randomRoomType($variant);
        $pricePerPerson = $this->roomPrice($variant, $roomType, (float) $package->price);

        $memberCount = random_int(1, 100) <= 25 ? 2 : 1;
        $registeredAt = Carbon::now()->subDays(random_int(1, 200))->subMinutes(random_int(0, 720));
        if ($registeredAt->isFuture()) {
            $registeredAt = Carbon::now()->subMinutes(random_int(5, 600));
        }

        $family = $this->makeMemberIdentity($memberCount, $registeredAt);

        $primary = $family[0];

        // A. Akun jamaah dummy
        $user = User::create([
            'name' => $primary['name'],
            'email' => $this->uniqueDummyEmail($primary['name']),
            'phone' => $primary['phone'],
            'password' => Hash::make('password123'),
            'role' => 'jamaah',
            'is_active' => true,
            'gender' => $primary['gender'],
            'birth_place' => $primary['birth_place'],
            'birth_date' => $primary['birth_date'],
            'address' => $primary['address'],
            'email_verified_at' => $registeredAt,
            'is_dummy' => true,
            'created_at' => $registeredAt,
            'updated_at' => $registeredAt,
        ]);
        $this->stamp('users', $user->id, $registeredAt);

        // B. Sumber pendaftaran
        $sourceRoll = random_int(1, 100);
        if ($sourceRoll <= 55) {
            $source = 'website';
            $createdBy = null;
        } elseif ($sourceRoll <= 75) {
            $source = 'walk_in';
            $createdBy = $admin?->id;
        } elseif ($sourceRoll <= 90) {
            $source = 'whatsapp';
            $createdBy = $admin?->id;
        } else {
            $source = 'telepon';
            $createdBy = $admin?->id;
        }

        $registration = Registration::create([
            'user_id' => $user->id,
            'contact_email' => $user->email,
            'contact_phone' => $user->phone,
            'created_by' => $createdBy,
            'agent_id' => null,
            'registration_source' => $source,
            'package_id' => $package->id,
            'package_variant_id' => $variant->id,
            'room_type' => $roomType,
            'status' => $scenario['status'],
            'cancellation_status' => $scenario['cancel'] ?? false ? RegistrationCancellation::STATUS_APPROVED : null,
            'is_dummy' => true,
            'created_at' => $registeredAt,
            'updated_at' => $registeredAt,
        ]);
        $this->stamp('registrations', $registration->id, $registeredAt);

        // C. Anggota jamaah + dokumen
        $memberRecords = [];
        foreach ($family as $mIndex => $identity) {
            $memberCreatedAt = $registeredAt->copy()->addMinutes($mIndex * 3);

            $hasKtp = $identity['has_ktp'];
            $isMarried = $identity['marital_status'] === 'menikah';

            $documentPlan = $this->documentPlan(
                $scenario['docs'],
                $hasKtp,
                $isMarried,
                $identity['relationship'] === 'anak',
            );

            $memberDocStatus = $scenario['member_doc'];

            $docPaths = [];
            foreach ($documentPlan as $code => $status) {
                if (!isset($docTypes[$code])) {
                    continue;
                }
                $docPaths[$code] = $this->writeDummyDocumentFile($code);
            }

            $rejectionReason = $memberDocStatus === RegistrationMember::DOC_STATUS_DITOLAK
                ? 'Foto KTP kurang jelas/buram, mohon unggah ulang dokumen yang terbaca.'
                : null;

            $member = RegistrationMember::create([
                'registration_id' => $registration->id,
                'name' => $identity['name'],
                'birth_place' => $identity['birth_place'],
                'birth_date' => $identity['birth_date'],
                'gender' => $identity['gender'],
                'marital_status' => $identity['marital_status'],
                'occupation' => $identity['occupation'],
                'heir_name' => $identity['heir_name'],
                'heir_relationship' => $identity['heir_relationship'],
                'heir_phone' => $identity['heir_phone'],
                'nik' => $identity['nik'],
                'address' => $identity['address'],
                'ktp_file' => $hasKtp ? ($docPaths['KTP'] ?? null) : null,
                'birth_certificate_file' => $docPaths['AKTA_LAHIR'] ?? (!$hasKtp ? ($docPaths['IJAZAH'] ?? null) : null),
                'no_kk' => $identity['no_kk'],
                'kk_file' => $docPaths['KK'] ?? null,
                'no_passport' => $identity['no_passport'],
                'passport_file' => $docPaths['PASPOR'] ?? null,
                'marriage_book_file' => $docPaths['BUKU_NIKAH'] ?? null,
                'relationship' => $identity['relationship'],
                'has_ktp' => $hasKtp,
                'document_status' => $memberDocStatus,
                'rejection_reason' => $rejectionReason,
                'verified_at' => $memberDocStatus === RegistrationMember::DOC_STATUS_DISETUJUI ? $memberCreatedAt->copy()->addHours(3) : null,
                'verified_by' => $memberDocStatus === RegistrationMember::DOC_STATUS_DISETUJUI ? $admin?->id : null,
                'rejected_at' => $memberDocStatus === RegistrationMember::DOC_STATUS_DITOLAK ? $memberCreatedAt->copy()->addHours(2) : null,
                'rejected_by' => $memberDocStatus === RegistrationMember::DOC_STATUS_DITOLAK ? $admin?->id : null,
                'is_dummy' => true,
                'created_at' => $memberCreatedAt,
                'updated_at' => $memberCreatedAt,
            ]);
            $this->stamp('registration_members', $member->id, $memberCreatedAt);
            $relations++;

            if ($scenario['seat'] ?? false) {
                $member->update(['seat_number' => $this->seatNumber($mIndex)]);
            }

            foreach ($documentPlan as $code => $status) {
                if (!isset($docTypes[$code], $docPaths[$code])) {
                    continue;
                }

                $isValid = $status === JamaahDocument::STATUS_VALID;
                $isRejected = $status === JamaahDocument::STATUS_DITOLAK;
                $verifiedAt = $isValid ? $memberCreatedAt->copy()->addHours(2) : null;

                $document = JamaahDocument::create([
                    'registration_member_id' => $member->id,
                    'document_type_id' => $docTypes[$code]->id,
                    'file_path' => $docPaths[$code],
                    'status' => $status,
                    'rejection_reason' => $isRejected ? 'Dokumen tidak terbaca / tidak sesuai, mohon unggah ulang.' : null,
                    'verified_by' => $isValid ? $admin?->id : null,
                    'verified_at' => $verifiedAt,
                    'is_dummy' => true,
                    'created_at' => $memberCreatedAt,
                    'updated_at' => $memberCreatedAt,
                ]);
                $this->stamp('jamaah_documents', $document->id, $memberCreatedAt);
                $relations++;
            }

            if ($memberDocStatus === RegistrationMember::DOC_STATUS_DISETUJUI) {
                DocumentVerificationHistory::create([
                    'registration_member_id' => $member->id,
                    'status' => RegistrationMember::DOC_STATUS_DISETUJUI,
                    'reason' => 'Dokumen dummy lengkap dan sesuai (verifikasi otomatis data uji).',
                    'action_by' => $admin?->id ?? $user->id,
                    'created_at' => $memberCreatedAt->copy()->addHours(3),
                    'is_dummy' => true,
                ]);
                $relations++;
            } elseif ($memberDocStatus === RegistrationMember::DOC_STATUS_DITOLAK) {
                DocumentVerificationHistory::create([
                    'registration_member_id' => $member->id,
                    'status' => RegistrationMember::DOC_STATUS_DITOLAK,
                    'reason' => $rejectionReason,
                    'action_by' => $admin?->id ?? $user->id,
                    'created_at' => $memberCreatedAt->copy()->addHours(2),
                    'is_dummy' => true,
                ]);
                $relations++;
            }

            $memberRecords[] = $member;
        }

        // D. Invoice
        $totalPrice = $pricePerPerson * count($memberRecords);
        $dpAmount = (float) (round(($totalPrice * ((int) \App\Models\SystemSetting::get('dp_percentage', 30) / 100)) / 1000) * 1000);
        $dpAmount = min($dpAmount, (float) $totalPrice);

        $paymentPlan = $this->paymentPlan($scenario['payment'], (float) $totalPrice, $dpAmount);

        $approvedTotal = 0.0;
        foreach ($paymentPlan as $plan) {
            if ($plan['status'] === Payment::STATUS_DISETUJUI) {
                $approvedTotal += $plan['amount'];
            }
        }
        $approvedTotal = min($approvedTotal, (float) $totalPrice);

        $invoice = Invoice::create([
            'registration_id' => $registration->id,
            'total_price' => $totalPrice,
            'total_paid' => $approvedTotal,
            'remaining_balance' => max(0, $totalPrice - $approvedTotal),
            'due_date' => $registeredAt->copy()->addDays(14)->toDateString(),
            'is_dummy' => true,
            'created_at' => $registeredAt,
            'updated_at' => $registeredAt,
        ]);
        $this->stamp('invoices', $invoice->id, $registeredAt);
        $relations++;

        // E. Pembayaran
        $runningPaid = 0.0;
        foreach ($paymentPlan as $index => $plan) {
            $paymentDate = $registeredAt->copy()->addDays(($index + 1) * random_int(2, 7))->addHours(random_int(1, 8));
            if ($paymentDate->isFuture()) {
                $paymentDate = Carbon::now()->subHours(random_int(1, 12));
            }

            $isApproved = $plan['status'] === Payment::STATUS_DISETUJUI;
            $isRejected = $plan['status'] === Payment::STATUS_DITOLAK;
            $method = $plan['method'];

            $proof = $method === 'transfer' ? $this->writeDummyPaymentFile() : null;

            $payment = Payment::create([
                'registration_id' => $registration->id,
                'type' => $plan['type'],
                'payment_method' => $method,
                'amount' => $plan['amount'],
                'proof_file' => $proof,
                'uploaded_by' => $user->id,
                'status' => $plan['status'],
                'rejection_reason' => $isRejected ? 'Nominal transfer tidak sesuai dengan tagihan, mohon periksa kembali.' : null,
                'verified_by' => $isApproved ? $admin?->id : null,
                'verified_at' => $isApproved ? $paymentDate->copy()->addHours(2) : null,
                'rejected_by' => $isRejected ? $admin?->id : null,
                'rejected_at' => $isRejected ? $paymentDate->copy()->addHours(2) : null,
                'is_dummy' => true,
                'created_at' => $paymentDate,
                'updated_at' => $paymentDate,
            ]);
            $this->stamp('payments', $payment->id, $paymentDate);
            $relations++;

            if ($isApproved) {
                $runningPaid += $plan['amount'];
            }
        }

        // F. Pembatalan (jika skenario dibatalkan)
        if ($scenario['cancel'] ?? false) {
            $feePercentage = 2;
            $feeAmount = round($totalPrice * ($feePercentage / 100), 2);
            $refundAmount = max(0, $approvedTotal - $feeAmount);

            RegistrationCancellation::create([
                'registration_id' => $registration->id,
                'registration_member_id' => null,
                'user_id' => $user->id,
                'reason' => 'Jamaah berhalangan berangkat karena kondisi keluarga (data dummy).',
                'fee_amount' => $feeAmount,
                'fee_percentage' => $feePercentage,
                'refund_amount' => $refundAmount,
                'category' => 'Setelah Menjadi Pendaftar / > 25 Hari (2%)',
                'status' => RegistrationCancellation::STATUS_APPROVED,
                'requested_at' => $registeredAt->copy()->addDays(10),
                'processed_by' => $admin?->id,
                'processed_at' => $registeredAt->copy()->addDays(12),
                'created_at' => $registeredAt->copy()->addDays(10),
                'updated_at' => $registeredAt->copy()->addDays(12),
                'is_dummy' => true,
            ]);
            $relations++;
        }

        return ['registration' => $registration, 'relations' => $relations];
    }

    /**
     * Identitas anggota (1-2 orang) yang konsisten untuk satu pendaftaran.
     *
     * @return array<int, array<string, mixed>>
     */
    private function makeMemberIdentity(int $count, Carbon $registeredAt): array
    {
        $members = [];
        $sharedKk = $this->dummyNik();
        $sharedAddress = $this->dummyAddress();

        for ($i = 0; $i < $count; $i++) {
            $gender = random_int(1, 100) <= 50 ? 'laki-laki' : 'perempuan';
            $isChild = $i > 0 && random_int(1, 100) <= 35;
            $age = $isChild ? random_int(6, 15) : random_int(21, 68);
            $birthDate = $registeredAt->copy()->subYears($age)->subDays(random_int(0, 340))->startOfDay();

            $first = $gender === 'laki-laki'
                ? self::MALE_NAMES[array_rand(self::MALE_NAMES)]
                : self::FEMALE_NAMES[array_rand(self::FEMALE_NAMES)];
            $last = self::LAST_NAMES[array_rand(self::LAST_NAMES)];
            $name = $first . ' ' . $last;

            $marital = $isChild ? 'belum_menikah' : self::MARITAL_STATUSES[array_rand(self::MARITAL_STATUSES)];
            $relationship = $i === 0 ? 'diri_sendiri' : ($isChild ? 'anak' : ($gender === 'laki-laki' ? 'suami' : 'istri'));

            if ($i > 0 && !$isChild) {
                $marital = 'menikah';
            }
            if ($isChild) {
                $marital = 'belum_menikah';
            }

            $hasKtp = !$isChild && $age >= 17;

            $heirGender = $gender === 'laki-laki' ? 'perempuan' : 'laki-laki';
            $heirFirst = $heirGender === 'laki-laki'
                ? self::MALE_NAMES[array_rand(self::MALE_NAMES)]
                : self::FEMALE_NAMES[array_rand(self::FEMALE_NAMES)];
            $heirRelationship = $isChild ? 'orang_tua' : ($gender === 'laki-laki' ? 'istri' : 'suami');

            $members[] = [
                'name' => $name,
                'gender' => $gender,
                'birth_place' => self::CITIES[array_rand(self::CITIES)],
                'birth_date' => $birthDate->toDateString(),
                'marital_status' => $marital,
                'occupation' => $isChild ? 'Pelajar' : self::OCCUPATIONS[array_rand(self::OCCUPATIONS)],
                'heir_name' => $heirFirst . ' ' . self::LAST_NAMES[array_rand(self::LAST_NAMES)],
                'heir_relationship' => $heirRelationship,
                'heir_phone' => $this->dummyPhone(),
                'phone' => $this->dummyPhone(),
                'nik' => $this->dummyNik(),
                'no_kk' => $sharedKk,
                'no_passport' => 'Z' . str_pad((string) random_int(0, 9999999), 7, '0', STR_PAD_LEFT),
                'address' => $sharedAddress,
                'relationship' => $relationship,
                'has_ktp' => $hasKtp,
            ];
        }

        return $members;
    }

    /**
     * Rencana dokumen per anggota berdasarkan profil skenario.
     *
     * @return array<string, string> code => status JamaahDocument
     */
    private function documentPlan(string $profile, bool $hasKtp, bool $isMarried, bool $isChild): array
    {
        $identityCode = $hasKtp ? DocumentType::CODE_KTP : DocumentType::CODE_AKTA_LAHIR;

        $a = [DocumentType::CODE_KK => JamaahDocument::STATUS_VALID, $identityCode => JamaahDocument::STATUS_VALID];
        if ($isChild) {
            $a[DocumentType::CODE_AKTA_LAHIR] = JamaahDocument::STATUS_VALID;
        }

        $b = [
            DocumentType::CODE_PASPOR,
            DocumentType::CODE_VISA,
            DocumentType::CODE_VAKSIN_MENINGITIS,
            DocumentType::CODE_PAS_FOTO,
        ];
        if ($isMarried) {
            $b[] = DocumentType::CODE_BUKU_NIKAH;
        }

        $pending = JamaahDocument::STATUS_MENUNGGU_VERIFIKASI;
        $valid = JamaahDocument::STATUS_VALID;
        $rejected = JamaahDocument::STATUS_DITOLAK;

        return match ($profile) {
            'pending_initial' => [
                DocumentType::CODE_KK => $pending,
                $identityCode => $pending,
            ],
            'pending_all' => array_merge(
                [
                    DocumentType::CODE_KK => $pending,
                    $identityCode => $pending,
                    DocumentType::CODE_PASPOR => $pending,
                ],
                $isChild ? [DocumentType::CODE_AKTA_LAHIR => $pending] : [],
            ),
            'partial' => [
                DocumentType::CODE_KK => $valid,
            ],
            'rejected' => [
                DocumentType::CODE_KK => $valid,
                $identityCode => $rejected,
            ],
            'complete_a' => $a,
            'departure_partial' => array_merge(
                $a,
                [
                    DocumentType::CODE_PASPOR => $valid,
                    ...($isMarried ? [DocumentType::CODE_BUKU_NIKAH => $valid] : []),
                ]
            ),
            'complete_all' => array_merge(
                $a,
                array_fill_keys($b, $valid)
            ),
            default => $a,
        };
    }

    /**
     * Rencana pembayaran: total yang disetujui tidak pernah melebihi harga paket.
     *
     * @return array<int, array{type: string, amount: float, status: string, method: string}>
     */
    private function paymentPlan(string $profile, float $total, float $dp): array
    {
        $remaining = max(0.0, $total - $dp);
        $method = fn () => random_int(1, 100) <= 75 ? 'transfer' : 'cash';
        $pending = Payment::STATUS_MENUNGGU_VERIFIKASI;
        $approved = Payment::STATUS_DISETUJUI;
        $rejectedStatus = Payment::STATUS_DITOLAK;

        $installment = fn (float $amount, string $status) => [
            'type' => Payment::TYPE_PELUNASAN,
            'amount' => round($amount, 2),
            'status' => $status,
            'method' => $method(),
        ];

        $dpPayment = fn (string $status) => [
            'type' => Payment::TYPE_DP,
            'amount' => round($dp, 2),
            'status' => $status,
            'method' => $method(),
        ];

        switch ($profile) {
            case 'none':
                return [];

            case 'rejected_dp':
                return [$dpPayment($rejectedStatus)];

            case 'dp_pending':
                return [$dpPayment($pending)];

            case 'dp_approved':
                return [$dpPayment($approved)];

            case 'dp_installment':
                return [
                    $dpPayment($approved),
                    $installment($remaining * 0.40, $approved),
                ];

            case 'near_full':
                $first = round(($remaining * 0.45) / 1000) * 1000;
                $second = round(($remaining * 0.35) / 1000) * 1000;
                $second = min($second, max(0, $remaining - $first));
                return array_values(array_filter([
                    $dpPayment($approved),
                    $first > 0 ? $installment($first, $approved) : null,
                    $second > 0 ? $installment($second, $approved) : null,
                ]));

            case 'full':
                $payments = [$dpPayment($approved)];
                $paid = $dp;
                if ($remaining > 0) {
                    $first = round(($remaining * 0.5) / 1000) * 1000;
                    $first = min($first, $remaining);
                    if ($first > 0) {
                        $payments[] = $installment($first, $approved);
                        $paid += $first;
                    }
                    $last = round($total - $paid, 2);
                    if ($last > 0) {
                        $payments[] = $installment($last, $approved);
                    }
                }
                return $payments;

            default:
                return [];
        }
    }

    private function randomRoomType(PackageVariant $variant): string
    {
        $types = $variant->prices->pluck('room_type')->all();
        if ($types === []) {
            return 'quad';
        }
        // Bobot: quad paling umum, lalu triple, lalu double.
        $weighted = array_merge(
            array_fill(0, 5, $types[array_rand($types)]),
            [in_array('quad', $types, true) ? 'quad' : $types[0]],
            [in_array('triple', $types, true) ? 'triple' : $types[0]],
            [in_array('double', $types, true) ? 'double' : $types[0]],
        );

        return $weighted[array_rand($weighted)];
    }

    private function roomPrice(PackageVariant $variant, string $roomType, float $fallback): float
    {
        $price = $variant->prices->firstWhere('room_type', $roomType);
        if (!$price) {
            return $fallback > 0 ? $fallback : 30000000;
        }

        $value = (float) ($price->promo_price ?: $price->normal_price);

        return $value > 0 ? $value : $fallback;
    }

    private function seatNumber(int $index): string
    {
        $letters = range('A', 'F');

        return (string) random_int(1, 35) . $letters[($index + random_int(0, 5)) % count($letters)];
    }

    // -------------------------------------------------------------------------
    // Internals: document types, files, helpers
    // -------------------------------------------------------------------------

    /**
     * Pastikan master document_types standar tersedia (idempotent, tidak mengubah data yang ada).
     *
     * @return array<string, DocumentType>
     */
    private function ensureDocumentTypes(): array
    {
        $now = now();
        foreach (self::DOC_TYPE_DEFINITIONS as $code => $def) {
            if (!DocumentType::where('code', $code)->exists()) {
                DB::table('document_types')->insert([
                    'name' => $def['name'],
                    'code' => $code,
                    'phase' => $def['phase'],
                    'blocking_stage' => $def['blocking_stage'],
                    'is_required' => $def['is_required'],
                    'description' => 'Jenis dokumen standar untuk alur verifikasi jamaah.',
                    'allowed_mimes' => $def['allowed_mimes'],
                    'max_size_kb' => 10240,
                    'created_at' => $now,
                    'updated_at' => $now,
                ]);
            }
        }

        return DocumentType::all()->keyBy('code')->all();
    }

    private function writeDummyDocumentFile(string $code): string
    {
        $extension = $code === DocumentType::CODE_VISA ? 'pdf' : 'jpg';
        $path = 'documents/dummy/' . Str::uuid() . '.' . $extension;

        Storage::disk('public')->put($path, $extension === 'pdf' ? $this->tinyPdfBytes() : $this->tinyJpgBytes());

        return $path;
    }

    private function writeDummyPaymentFile(): string
    {
        $path = 'payments/dummy/' . Str::uuid() . '.jpg';
        Storage::disk('public')->put($path, $this->tinyJpgBytes());

        return $path;
    }

    private function tinyJpgBytes(): string
    {
        return base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////wgALCAABAAEBAREA/8QAFBABAAAAAAAAAAAAAAAAAAAAAP/aAAgBAQABPxA=');
    }

    private function tinyPdfBytes(): string
    {
        return "%PDF-1.4\n1 0 obj<</Type/Catalog/Pages 2 0 R>>endobj\n2 0 obj<</Type/Pages/Count 1/Kids[3 0 R]>>endobj\n3 0 obj<</Type/Page/MediaBox[0 0 3 3]>>endobj\nxref\n0 4\n0000000000 65535 f\n0000000010 00000 n\n0000000053 00000 n\n0000000102 00000 n\ntrailer<</Size 4/Root 1 0 R>>\nstartxref\n149\n%%EOF\n";
    }

    private function dummyNik(): string
    {
        // Prefix 0000 menandakan NIK palsu/tidak valid secara administrasi (bukan NIK orang asli).
        $digits = '';
        for ($i = 0; $i < 12; $i++) {
            $digits .= random_int(0, 9);
        }

        return '0000' . $digits;
    }

    private function dummyPhone(): string
    {
        return '628' . random_int(11, 59) . str_pad((string) random_int(0, 9999999), 7, '0', STR_PAD_LEFT);
    }

    private function dummyAddress(): string
    {
        $city = self::CITIES[array_rand(self::CITIES)];

        return sprintf(
            '%s No. %d, RT %02d/RW %02d, Kel. %s, Kec. %s, %s %d',
            self::STREETS[array_rand(self::STREETS)],
            random_int(1, 199),
            random_int(1, 12),
            random_int(1, 12),
            self::DISTRICTS[array_rand(self::DISTRICTS)],
            self::DISTRICTS[array_rand(self::DISTRICTS)],
            $city,
            random_int(40100, 46999)
        );
    }

    private function uniqueDummyEmail(string $name): string
    {
        $slug = Str::slug($name) ?: 'jamaah';

        do {
            $email = $slug . '.' . Str::lower(Str::random(6)) . '@' . self::EMAIL_DOMAIN;
        } while (User::where('email', $email)->exists());

        return $email;
    }

    /**
     * Tetapkan created_at/updated_at secara eksplisit (created_at tidak masuk fillable).
     */
    private function stamp(string $table, int $id, Carbon $time): void
    {
        DB::table($table)->where('id', $id)->update([
            'created_at' => $time,
            'updated_at' => $time,
        ]);
    }

    private function safeMessage(\Throwable $e): string
    {
        $message = trim($e->getMessage());

        return Str::limit($message !== '' ? $message : get_class($e), 200);
    }
}
