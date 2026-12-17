<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\RegistrationMember;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RegistrationFormPdfService
{
    private const CELL_PITCH = 24.38;
    private const CELL_HEIGHT = 22.0;

    /**
     * Bangun daftar elemen overlay (koordinat px terhadap kanvas 1191 x 1871)
     * untuk formulir pendaftaran umrah ZEINTOUR.
     */
    public function buildElements(Registration $registration, RegistrationMember $member): array
    {
        $registration->loadMissing(['package', 'packageVariant', 'agent', 'creator', 'user']);
        $package = $registration->package;
        $elements = [];

        // ── A. PAKET PILIHAN ────────────────────────────────────────────────
        $departure = $package?->departure_date ? Carbon::parse($package->departure_date) : null;
        if ($departure) {
            $this->addCells($elements, $departure->format('d'), 408, 325, 2);
            $this->addCells($elements, $departure->format('m'), 470, 325, 2);
            $this->addCells($elements, $departure->format('Y'), 532, 325, 4);
        }

        $packageLabel = Str::lower(($package?->category_label ?? '') . ' ' . ($package?->name ?? ''));
        $packagePrice = (float) ($package?->price ?? 0);
        $packageBox = null;
        if (str_contains($packageLabel, 'vip')) {
            $packageBox = [615, 399]; // Umrah VIP
        } elseif (str_contains($packageLabel, 'promo') || str_contains($packageLabel, 'ekonomi') || ($packagePrice > 0 && $packagePrice < 30000000)) {
            $packageBox = [408, 399]; // Umrah Ekonomi
        } elseif ($packagePrice > 0 && $packagePrice >= 50000000) {
            $packageBox = [615, 364]; // Umrah Bisnis
        } elseif ($packagePrice > 0) {
            $packageBox = [408, 364]; // Umrah Hemat
        }
        if ($packageBox) {
            $this->addCheck($elements, $packageBox[0], $packageBox[1], 25, 22);
        }

        $roomBoxes = [
            'quad' => [926, 364],
            'double' => [1032, 364],
            'triple' => [926, 399],
            'suite' => [1032, 399],
        ];
        $roomKey = Str::lower((string) ($registration->room_type ?? ''));
        if (isset($roomBoxes[$roomKey])) {
            [$rx, $ry] = $roomBoxes[$roomKey];
            $this->addCheck($elements, $rx, $ry, 25, 22);
        }

        // ── B. DATA PESERTA UMRAH ───────────────────────────────────────────
        $fullName = Str::upper(trim((string) $member->name));
        $this->addCells($elements, $fullName, 408, 485, 29);   // Nama sesuai KTP
        $this->addCells($elements, $fullName, 408, 519, 29);   // Nama sesuai Paspor

        $gender = Str::lower((string) $member->gender);
        if (in_array($gender, ['laki-laki', 'laki_laki', 'pria', 'male'], true)) {
            $this->addCheck($elements, 408, 556, 25, 22);
        } elseif (in_array($gender, ['perempuan', 'wanita', 'female'], true)) {
            $this->addCheck($elements, 550, 556, 26, 22);
        }

        $this->addCells($elements, Str::upper(trim((string) $member->birth_place)), 408, 594, 10);
        if ($member->birth_date) {
            $birthDate = Carbon::parse($member->birth_date);
            $this->addCells($elements, $birthDate->format('d'), 749, 594, 2);
            $this->addCells($elements, $birthDate->format('m'), 871, 594, 2);
            $this->addCells($elements, $birthDate->format('Y'), 1017.5, 594, 4);
        }

        $this->addCells($elements, preg_replace('/\D+/', '', (string) $member->nik), 408, 631, 25);

        // Alamat lengkap (baris 1 & 2) + RT / RW / Desa-Kelurahan / Kecamatan / Kode pos
        $address = trim((string) $member->address);
        if ($address !== '') {
            $rt = $rw = $kel = $kec = $postal = '';
            if (preg_match('/\bRT\.?\s*0*(\d+)/i', $address, $m)) {
                $rt = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            }
            if (preg_match('/\bRW\.?\s*0*(\d+)/i', $address, $m)) {
                $rw = str_pad($m[1], 2, '0', STR_PAD_LEFT);
            }
            if (preg_match('/\b(?:Kel\.?|Kelurahan|Desa|Des\.?)\s*([^,]+)/i', $address, $m)) {
                $kel = trim($m[1]);
            }
            if (preg_match('/\b(?:Kec\.?|Kecamatan)\s*([^,]+)/i', $address, $m)) {
                $kec = trim($m[1]);
            }
            if (preg_match('/\b(\d{5})\b/', $address, $m)) {
                $postal = $m[1];
            }

            $street = preg_split(
                '/,?\s*(?:RT\.?\s*\d+|RW\.?\s*\d+|Kel\.?|Kelurahan|Desa|Des\.?|Kec\.?|Kecamatan)\b/i',
                $address,
                2
            )[0] ?? $address;
            $street = rtrim(trim($street), ', ');

            $city = '';
            $segments = array_values(array_filter(array_map('trim', explode(',', $address)), fn ($s) => $s !== ''));
            if (!empty($segments)) {
                $last = end($segments);
                $candidate = trim(preg_replace('/\b\d{5}\b/', '', $last));
                if ($candidate !== '' && !preg_match('/^(?:RT|RW|Kel|Desa|Kec)\b/i', $candidate)) {
                    $city = $candidate;
                }
            }

            $this->addCells($elements, $street, 408, 669, 29);
            $this->addCells($elements, $city, 408, 692, 29);
            $this->addCells($elements, $rt, 432, 717, 3);
            $this->addCells($elements, $rw, 554, 717, 3);
            $this->addCells($elements, $kel, 749, 717, 15);
            $this->addCells($elements, $kec, 480.5, 741, 14);
            $this->addCells($elements, $postal, 968.5, 741, 5);
        }

        $contactPhone = $registration->contact_phone ?: $registration->user?->phone;
        $this->addCells($elements, $this->normalizePhone($contactPhone), 798, 779, 12);

        // Nama Muhrim tidak tersedia pada data sistem; dikosongkan untuk diisi manual.

        // Pendidikan terakhir
        $educationBoxes = [
            'tidak_sekolah' => [408, 856, 25, 22],
            'sd' => [591, 856, 25, 22],
            'smp' => [699, 856, 25, 22],
            'sma' => [829, 856, 26, 22],
            'd3' => [591, 885, 25, 22],
            's1' => [699, 885, 25, 22],
            's2' => [829, 885, 26, 22],
            's3' => [976, 885, 25, 22],
        ];
        $eduKey = Str::lower((string) $member->last_education);
        if (isset($educationBoxes[$eduKey])) {
            [$ex, $ey, $ew, $eh] = $educationBoxes[$eduKey];
            $this->addCheck($elements, $ex, $ey, $ew, $eh);
        }

        // Pekerjaan
        $occupation = trim((string) $member->occupation);
        if ($occupation !== '') {
            $occLower = Str::lower($occupation);
            $jobBox = null;
            if (preg_match('/\b(pns|pegawai negeri|asn)\b/', $occLower)) {
                $jobBox = [408, 919, 25, 22]; // PNS
            } elseif (preg_match('/\b(wirausaha|wiraswasta|pengusaha|pedagang|dagang)\b/', $occLower)) {
                $jobBox = [591, 919, 25, 22]; // Wirausaha
            } elseif (preg_match('/\b(tni|polri|polisi|tentara)\b/', $occLower)) {
                $jobBox = [829, 919, 26, 22]; // TNI/POLRI
            } elseif (preg_match('/\b(tidak bekerja|belum bekerja|ibu rumah tangga|irt)\b/', $occLower)) {
                $jobBox = [976, 919, 25, 22]; // Tidak Bekerja
            } elseif (preg_match('/\b(karyawan|swasta|pegawai)\b/', $occLower)) {
                $jobBox = [408, 947, 25, 22]; // Karyawan Swasta
            } elseif (preg_match('/\bpetani\b/', $occLower)) {
                $jobBox = [591, 947, 25, 22]; // Petani
            } elseif (preg_match('/\bnelayan\b/', $occLower)) {
                $jobBox = [829, 947, 26, 22]; // Nelayan
            }

            if ($jobBox) {
                $this->addCheck($elements, $jobBox[0], $jobBox[1], $jobBox[2], $jobBox[3]);
            } else {
                $this->addCheck($elements, 976, 947, 25, 22); // Lainnya
                $otherText = trim((string) preg_replace('/^lainnya\s*[:\-]?\s*/i', '', $occupation));
                if ($otherText !== '' && Str::lower($otherText) !== 'lainnya') {
                    $elements[] = [
                        'type' => 'text',
                        'x' => 1072,
                        'y' => 950,
                        'w' => 116,
                        'h' => 20,
                        'value' => $otherText,
                        'font_size' => 6.1,
                        'align' => 'left',
                        'bold' => false,
                        'color' => '#111111',
                        'bg' => false,
                    ];
                }
            }
        }

        // Status menikah
        $marital = Str::lower((string) $member->marital_status);
        if ($marital === 'menikah') {
            $this->addCheck($elements, 408, 981, 25, 22);
        } elseif ($marital === 'belum_menikah') {
            $this->addCheck($elements, 591, 981, 25, 22);
        } elseif (in_array($marital, ['cerai_hidup', 'cerai_mati'], true)) {
            $this->addCheck($elements, 829, 981, 26, 22);
        }

        // ── C. KELUARGA DEKAT ───────────────────────────────────────────────
        $this->addCells($elements, Str::upper(trim((string) $member->heir_name)), 408, 1060, 29);
        $this->addCells($elements, $this->normalizePhone($member->heir_phone), 798, 1131, 12);

        // ── D. CATATAN PRIBADI ──────────────────────────────────────────────
        $conditions = $member->medical_conditions;
        if (is_string($conditions)) {
            $decoded = json_decode($conditions, true);
            $conditions = is_array($decoded) ? $decoded : [];
        }
        $conditions = is_array($conditions) ? array_values(array_filter($conditions, 'is_string')) : [];
        $conditionLabels = [];
        foreach ($conditions as $condition) {
            $conditionLabels[] = RegistrationMember::MEDICAL_CONDITION_OPTIONS[$condition]
                ?? Str::title(str_replace('_', ' ', $condition));
        }
        $this->addCells($elements, $conditionLabels ? implode(', ', $conditionLabels) : 'Tidak ada', 408, 1210, 29);

        $conditionBoxes = [
            'perokok' => [408, 1245, 25, 22],
            'tidak_tahan_ac' => [590, 1245, 25, 22],
            'mendengkur' => [829, 1245, 25, 22],
            'asma' => [408, 1278, 25, 23],
            'takut_ketinggian' => [590, 1278, 25, 22],
            'tidak_tahan_bising' => [829, 1278, 25, 22],
        ];
        foreach ($conditions as $condition) {
            if (isset($conditionBoxes[$condition])) {
                [$cx, $cy, $cw, $ch] = $conditionBoxes[$condition];
                $this->addCheck($elements, $cx, $cy, $cw, $ch);
            }
        }

        $vaccineBoxes = [
            'dosis_1' => [408, 1309, 25, 23],
            'dosis_2' => [590, 1309, 26, 23],
            'dosis_3' => [828, 1309, 26, 23],
            'booster' => [828, 1309, 26, 23],
        ];
        $vaccineKey = Str::lower((string) $member->covid_vaccine_dose);
        if (isset($vaccineBoxes[$vaccineKey])) {
            [$vx, $vy, $vw, $vh] = $vaccineBoxes[$vaccineKey];
            $this->addCheck($elements, $vx, $vy, $vw, $vh);
        }

        // ── E. DATA AGEN ────────────────────────────────────────────────────
        $agent = $registration->agent;
        if (!$agent && $registration->creator && method_exists($registration->creator, 'isAgen') && $registration->creator->isAgen()) {
            $agent = $registration->creator;
        }
        if ($agent) {
            $this->addCells($elements, Str::upper(trim((string) $agent->agent_code)), 408, 1385, 9);
            $this->addCells($elements, Str::upper(trim((string) $agent->name)), 408, 1416, 29);
        }

        // ── F. PERNYATAAN DAN TANDA TANGAN ──────────────────────────────────
        $formDate = $registration->created_at ? Carbon::parse($registration->created_at) : now();
        $monthNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $dateText = 'Bandung, ' . $formDate->day . ' ' . ($monthNames[(int) $formDate->month] ?? $formDate->format('F')) . ' ' . $formDate->year;
        $elements[] = [
            'type' => 'text',
            'x' => 816,
            'y' => 1620,
            'w' => 370,
            'h' => 28,
            'value' => $dateText,
            'font_size' => 9.2,
            'align' => 'left',
            'bold' => false,
            'color' => '#111111',
            'bg' => true,
        ];
        $elements[] = [
            'type' => 'text',
            'x' => 828,
            'y' => 1760,
            'w' => 292,
            'h' => 30,
            'value' => '( ' . trim((string) $member->name) . ' )',
            'font_size' => 9.2,
            'align' => 'center',
            'bold' => false,
            'color' => '#111111',
            'bg' => true,
        ];

        return $elements;
    }

    private function addCells(array &$elements, ?string $value, float $x, float $y, int $count, float $fontSize = 7.6): void
    {
        $value = trim((string) $value);
        if ($value === '') {
            return;
        }

        $elements[] = [
            'type' => 'cells',
            'value' => $value,
            'x' => $x,
            'y' => $y,
            'count' => $count,
            'font_size' => $fontSize,
        ];
    }

    private function addCheck(array &$elements, float $x, float $y, float $w, float $h): void
    {
        $elements[] = [
            'type' => 'check',
            'box_x' => $x,
            'box_y' => $y,
            'box_w' => $w,
            'box_h' => $h,
        ];
    }

    private function normalizePhone(?string $phone): string
    {
        $digits = preg_replace('/\D+/', '', (string) $phone) ?? '';
        if ($digits === '') {
            return '';
        }
        if (str_starts_with($digits, '62')) {
            $digits = '0' . substr($digits, 2);
        }

        return $digits;
    }
}
