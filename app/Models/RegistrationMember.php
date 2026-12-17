<?php

namespace App\Models;

use App\Services\ImageUploadService;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class RegistrationMember extends Model
{
    use HasFactory;

    // PRD Section 11 Document Statuses
    public const DOC_STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';
    public const DOC_STATUS_DISETUJUI = 'disetujui';
    public const DOC_STATUS_DITOLAK = 'ditolak';

    /**
     * PRD Section 9 - Data Anggota Keluarga (per orang):
     * NIK + file KTP, No. KK + file KK, No. Paspor + file Paspor,
     * Hubungan keluarga, file Buku Nikah, file Akta Kelahiran
     */
    protected $fillable = [
        'registration_id',
        'name',
        'birth_place',
        'birth_date',
        'gender',
        'nik',
        'address',
        'ktp_file',
        'no_kk',
        'kk_file',
        'no_passport',
        'seat_number',
        'passport_file',
        'relationship',
        'marital_status',
        'last_education',
        'occupation',
        'medical_conditions',
        'covid_vaccine_dose',
        'heir_name',
        'heir_relationship',
        'heir_phone',
        'is_dummy',
        'has_ktp',
        'marriage_book_file',
        'birth_certificate_file',
        'document_status',
        'rejection_reason',
        'verified_at',
        'verified_by',
        'rejected_at',
        'rejected_by',
    ];

    protected $appends = [
        'relationship_label',
        'marital_status_label',
        'document_status_label',
        'gender_label',
        'last_education_label',
        'medical_conditions_labels',
        'covid_vaccine_dose_label',
    ];

    public const LAST_EDUCATION_OPTIONS = [
        'tidak_sekolah' => 'Tidak / Belum Sekolah',
        'sd' => 'SD / MI',
        'smp' => 'SMP / MTs',
        'sma' => 'SMA / SMK / MA',
        'd3' => 'D3 / Diploma',
        's1' => 'S1 / Sarjana',
        's2' => 'S2 / Magister',
        's3' => 'S3 / Doktor',
    ];

    public const OCCUPATION_OPTIONS = [
        'pns' => 'PNS',
        'wirausaha' => 'Wirausaha',
        'tni_polri' => 'TNI/POLRI',
        'tidak_bekerja' => 'Tidak Bekerja',
        'karyawan_swasta' => 'Karyawan Swasta',
        'petani' => 'Petani',
        'nelayan' => 'Nelayan',
        'lainnya' => 'Lainnya',
    ];

    public const MEDICAL_CONDITION_OPTIONS = [
        'perokok' => 'Perokok',
        'tidak_tahan_ac' => 'Tidak Tahan AC',
        'mendengkur' => 'Mendengkur',
        'asma' => 'Asma',
        'takut_ketinggian' => 'Takut Ketinggian',
        'tidak_tahan_bising' => 'Tidak Tahan Bising',
    ];

    public const COVID_VACCINE_DOSE_OPTIONS = [
        'belum' => 'Belum Vaksin',
        'dosis_1' => 'Dosis 1',
        'dosis_2' => 'Dosis 2',
        'dosis_3' => 'Dosis 3 (Booster)',
    ];

    /**
     * Model boot: Otomatis hapus seluruh file fisik berkas saat record anggota dihapus.
     */
    protected static function booted(): void
    {
        static::deleting(function (RegistrationMember $member) {
            $imageService = app(ImageUploadService::class);
            $imageService->deleteFile($member->ktp_file);
            $imageService->deleteFile($member->kk_file);
            $imageService->deleteFile($member->passport_file);
            $imageService->deleteFile($member->marriage_book_file);
            $imageService->deleteFile($member->birth_certificate_file);
        });
    }

    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
            'has_ktp' => 'boolean',
            'medical_conditions' => 'array',
            'verified_at' => 'datetime',
            'rejected_at' => 'datetime',
        ];
    }

    /**
     * Accessor label jenis kelamin (Laki-laki / Perempuan)
     */
    protected function genderLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->gender) {
                'laki-laki' => 'Laki-laki',
                'perempuan' => 'Perempuan',
                default => $this->gender ? ucfirst($this->gender) : '-',
            },
        );
    }

    /**
     * Accessor label status pernikahan (Menikah, Belum Menikah, dll)
     */
    protected function maritalStatusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->marital_status) {
                'menikah' => 'Menikah',
                'belum_menikah' => 'Belum Menikah',
                'cerai_hidup' => 'Cerai Hidup',
                'cerai_mati' => 'Cerai Mati',
                default => $this->marital_status ? ucwords(str_replace('_', ' ', $this->marital_status)) : 'Belum Menikah',
            },
        );
    }

    protected function lastEducationLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => self::LAST_EDUCATION_OPTIONS[$this->last_education] ?? ($this->last_education ? ucwords(str_replace('_', ' ', $this->last_education)) : '-'),
        );
    }

    protected function medicalConditionsLabels(): Attribute
    {
        return Attribute::make(
            get: function () {
                $conditions = $this->medical_conditions;
                if (is_string($conditions)) {
                    $decoded = json_decode($conditions, true);
                    $conditions = is_array($decoded) ? $decoded : [];
                }
                if (!is_array($conditions) || empty($conditions)) {
                    return [];
                }

                return array_values(array_map(
                    fn ($condition) => self::MEDICAL_CONDITION_OPTIONS[$condition] ?? ucwords(str_replace('_', ' ', (string) $condition)),
                    array_filter($conditions, fn ($condition) => is_string($condition) && $condition !== '')
                ));
            },
        );
    }

    protected function covidVaccineDoseLabel(): Attribute
    {
        return Attribute::make(
            get: function () {
                // Kompatibilitas data lama: 'booster' disamakan dengan Dosis 3 (Booster).
                $dose = $this->covid_vaccine_dose === 'booster' ? 'dosis_3' : $this->covid_vaccine_dose;

                return self::COVID_VACCINE_DOSE_OPTIONS[$dose]
                    ?? ($dose ? ucwords(str_replace('_', ' ', $dose)) : '-');
            },
        );
    }

    /**
     * Mutator NIK: Pastikan hanya angka 0-9 (maks 16 digit) yang disimpan.
     */
    protected function nik(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value !== null ? substr(preg_replace('/[^0-9]/', '', $value), 0, 16) : null,
        );
    }

    /**
     * Mutator No. KK: Pastikan hanya angka 0-9 (maks 16 digit) yang disimpan.
     */
    protected function noKk(): Attribute
    {
        return Attribute::make(
            set: fn (?string $value) => $value !== null ? substr(preg_replace('/[^0-9]/', '', $value), 0, 16) : null,
        );
    }

    // ──────────────────────────────────────────────────
    // Status helper methods
    // ──────────────────────────────────────────────────

    /**
     * Apakah dokumen sudah diverifikasi (final).
     */
    public function isVerified(): bool
    {
        return $this->document_status === self::DOC_STATUS_DISETUJUI;
    }

    /**
     * Apakah dokumen ditolak dan perlu diperbaiki.
     */
    public function isRejected(): bool
    {
        return $this->document_status === self::DOC_STATUS_DITOLAK;
    }

    /**
     * Apakah dokumen masih menunggu verifikasi.
     */
    public function isPending(): bool
    {
        return $this->document_status === self::DOC_STATUS_MENUNGGU_VERIFIKASI;
    }

    // ──────────────────────────────────────────────────
    // Accessors
    // ──────────────────────────────────────────────────

    /**
     * Label hubungan keluarga yang ramah pengguna.
     */
    protected function relationshipLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->relationship) {
                'diri_sendiri' => 'Diri Sendiri (Pemesan)',
                'suami' => 'Suami',
                'istri' => 'Istri',
                'anak' => 'Anak',
                'orang_tua' => 'Orang Tua',
                'saudara' => 'Saudara Kandung',
                default => ucwords(str_replace('_', ' ', $this->relationship ?? '')),
            }
        );
    }

    /**
     * Label status dokumen.
     */
    protected function documentStatusLabel(): Attribute
    {
        return Attribute::make(
            get: fn () => match ($this->document_status) {
                self::DOC_STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
                self::DOC_STATUS_DISETUJUI => 'Sudah Diverifikasi',
                self::DOC_STATUS_DITOLAK => 'Perlu Diperbaiki',
                default => ucwords(str_replace('_', ' ', $this->document_status ?? '')),
            }
        );
    }

    public function getKtpUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('ktp_file');
    }

    public function getKkUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('kk_file');
    }

    public function getPassportUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('passport_file');
    }

    public function getMarriageBookUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('marriage_book_file');
    }

    public function getBirthCertificateUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('birth_certificate_file');
    }

    public function getKtpDownloadUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('ktp_file', true);
    }

    public function getKkDownloadUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('kk_file', true);
    }

    public function getPassportDownloadUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('passport_file', true);
    }

    public function getMarriageBookDownloadUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('marriage_book_file', true);
    }

    public function getBirthCertificateDownloadUrlAttribute(): ?string
    {
        return $this->getMemberFileUrl('birth_certificate_file', true);
    }

    public function getMemberFileUrl(string $type, bool $isDownload = false): ?string
    {
        $filePath = $this->{$type} ?? null;
        if (!$filePath) {
            return null;
        }

        if (\Illuminate\Support\Facades\Route::has('documents.member-file.show') && $this->id) {
            $params = ['member' => $this, 'type' => $type];
            if ($isDownload) {
                $params['download'] = 1;
            }
            return route('documents.member-file.show', $params);
        }

        return Storage::url($filePath);
    }

    public function isMemberFilePdf(string $type): bool
    {
        $filePath = $this->{$type} ?? null;
        return $filePath ? str_ends_with(strtolower($filePath), '.pdf') : false;
    }

    public function isMemberFileImage(string $type): bool
    {
        $filePath = $this->{$type} ?? null;
        if (!$filePath) {
            return false;
        }
        $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
        return in_array($ext, ['jpg', 'jpeg', 'png', 'webp']);
    }

    // ──────────────────────────────────────────────────
    // Relationships
    // ──────────────────────────────────────────────────

    /**
     * Anggota keluarga milik satu pendaftaran.
     */
    public function registration(): BelongsTo
    {
        return $this->belongsTo(Registration::class);
    }

    /**
     * Admin yang memverifikasi dokumen.
     */
    public function verifiedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Admin yang menolak dokumen.
     */
    public function rejectedByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    /**
     * Riwayat perubahan status dokumen (audit trail).
     */
    public function verificationHistories(): HasMany
    {
        return $this->hasMany(DocumentVerificationHistory::class);
    }

    /**
     * Apakah anggota ini berhubungan sebagai pasangan (suami/istri).
     * Field relationship tetap digunakan untuk keperluan manifes dan mahram.
     */
    public function isSpouse(): bool
    {
        return in_array($this->relationship, ['suami', 'istri']);
    }

    /**
     * Manual registrations created with null relationship require a birth certificate
     * for travelers younger than 17 on the registration date. Legacy relationship
     * data remains authoritative for older records, including records without DOB.
     */
    public function requiresBirthCertificate(): bool
    {
        return $this->relationship === 'anak' || $this->requiresAgeBasedBirthCertificate();
    }

    public function requiresAgeBasedBirthCertificate(): bool
    {
        if ($this->relationship !== null) {
            return false;
        }
        if (!$this->birth_date || !$this->registration?->created_at) {
            return false;
        }

        if ($this->registration->getRawOriginal('registration_source') === 'website') {
            return false;
        }

        $birthDate = $this->birth_date instanceof Carbon
            ? $this->birth_date->copy()->startOfDay()
            : Carbon::parse($this->birth_date)->startOfDay();
        $registeredAt = $this->registration->created_at->copy()->startOfDay();
        $age = $registeredAt->year - $birthDate->year;
        if ($registeredAt->lt($birthDate->copy()->addYears($age))) {
            $age--;
        }

        return $age < 17;
    }

    /**
     * Apakah calon jamaah berstatus menikah —
     * menentukan apakah Buku Nikah wajib diupload pada Dokumen Kelompok B (Tahap 7).
     */
    public function isMarried(): bool
    {
        return $this->marital_status === 'menikah';
    }

    /**
     * Seluruh dokumen yang diunggah anggota jamaah (baik tahap awal maupun keberangkatan).
     */
    public function documents(): HasMany
    {
        return $this->hasMany(JamaahDocument::class, 'registration_member_id');
    }

    /**
     * Dokumen tahap keberangkatan untuk anggota jamaah ini.
     */
    public function departureDocuments(): HasMany
    {
        return $this->hasMany(JamaahDocument::class, 'registration_member_id')
            ->whereHas('documentType', function ($query) {
                $query->where('phase', DocumentType::PHASE_KEBERANGKATAN);
            });
    }

    /**
     * Ambil dokumen keberangkatan berdasarkan kode (VISA, VAKSIN_MENINGITIS, FOTO_VISA).
     */
    public function getDocumentByCode(string $code): ?JamaahDocument
    {
        if ($this->relationLoaded('documents')) {
            return $this->documents->first(fn($d) => $d->documentType && $d->documentType->code === $code);
        }

        return $this->documents()->whereHas('documentType', fn($q) => $q->where('code', $code))->first();
    }

    /**
     * Riwayat pengajuan pembatalan untuk anggota jamaah ini.
     */
    public function cancellations(): HasMany
    {
        return $this->hasMany(RegistrationCancellation::class, 'registration_member_id');
    }

    /**
     * Pengajuan pembatalan terkini untuk anggota jamaah ini.
     */
    public function latestCancellation(): \Illuminate\Database\Eloquent\Relations\HasOne
    {
        return $this->hasOne(RegistrationCancellation::class, 'registration_member_id')->latestOfMany();
    }

    /**
     * Cek apakah anggota jamaah ini memiliki pengajuan pembatalan yang sedang menunggu verifikasi Admin.
     */
    public function hasPendingCancellation(): bool
    {
        if ($this->relationLoaded('cancellations')) {
            return $this->cancellations
                ->contains(fn ($c) => $c->status === RegistrationCancellation::STATUS_PENDING);
        }

        return $this->cancellations()
            ->where('status', RegistrationCancellation::STATUS_PENDING)
            ->exists();
    }

    /**
     * Cek apakah pembatalan untuk anggota jamaah ini telah disetujui Admin.
     */
    public function isCancelled(): bool
    {
        if ($this->relationLoaded('cancellations')) {
            return $this->cancellations
                ->contains(fn ($c) => $c->status === RegistrationCancellation::STATUS_APPROVED);
        }

        return $this->cancellations()
            ->where('status', RegistrationCancellation::STATUS_APPROVED)
            ->exists();
    }
}
