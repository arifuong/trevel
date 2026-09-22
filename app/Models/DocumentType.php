<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DocumentType extends Model
{
    use HasFactory;

    public const PHASE_AWAL = 'awal';
    public const PHASE_KEBERANGKATAN = 'keberangkatan';

    public const BLOCKING_STAGE_TAHAP_1 = 'tahap_1';
    public const BLOCKING_STAGE_TAHAP_7 = 'tahap_7';

    public const CODE_KTP = 'KTP';
    public const CODE_KK = 'KK';
    public const CODE_PASPOR = 'PASPOR';
    public const CODE_BUKU_NIKAH = 'BUKU_NIKAH';
    public const CODE_AKTA_LAHIR = 'AKTA_LAHIR';
    public const CODE_IJAZAH = 'IJAZAH';
    public const CODE_VISA = 'VISA';
    public const CODE_VAKSIN_MENINGITIS = 'VAKSIN_MENINGITIS';
    public const CODE_PAS_FOTO = 'PAS_FOTO';
    public const CODE_FOTO_VISA = 'PAS_FOTO'; // Alias untuk backward compatibility

    /**
     * Kode-kode dokumen identitas yang saling eksklusif (pilih salah satu).
     * KTP vs Akta Kelahiran vs Ijazah — group "Identitas Diri".
     */
    public const IDENTITY_GROUP_CODES = [self::CODE_KTP, self::CODE_AKTA_LAHIR, self::CODE_IJAZAH];

    protected $fillable = [
        'name',
        'code',
        'phase',
        'blocking_stage',
        'is_required',
        'description',
        'allowed_mimes',
        'max_size_kb',
    ];

    protected function casts(): array
    {
        return [
            'is_required' => 'boolean',
            'max_size_kb' => 'integer',
        ];
    }

    public function jamaahDocuments(): HasMany
    {
        return $this->hasMany(JamaahDocument::class);
    }

    public function isDeparturePhase(): bool
    {
        return $this->phase === self::PHASE_KEBERANGKATAN;
    }

    public function isInitialPhase(): bool
    {
        return $this->phase === self::PHASE_AWAL;
    }

    public function isBlockingStageTahap1(): bool
    {
        return $this->blocking_stage === self::BLOCKING_STAGE_TAHAP_1;
    }

    public function isBlockingStageTahap7(): bool
    {
        return $this->blocking_stage === self::BLOCKING_STAGE_TAHAP_7;
    }

    public function isIdentityDocument(): bool
    {
        return in_array($this->code, self::IDENTITY_GROUP_CODES);
    }

    public function scopeDeparturePhase($query)
    {
        return $query->where('phase', self::PHASE_KEBERANGKATAN);
    }

    public function scopeInitialPhase($query)
    {
        return $query->where('phase', self::PHASE_AWAL);
    }

    public function scopeBlockingStageTahap1($query)
    {
        return $query->where('blocking_stage', self::BLOCKING_STAGE_TAHAP_1);
    }

    public function scopeBlockingStageTahap7($query)
    {
        return $query->where('blocking_stage', self::BLOCKING_STAGE_TAHAP_7);
    }

    public function scopeRequired($query)
    {
        return $query->where('is_required', true);
    }

    public function getIsMandatoryAttribute(): bool
    {
        return (bool) $this->is_required;
    }
}
