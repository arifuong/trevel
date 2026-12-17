<?php

namespace App\Services;

use App\Models\User;

class AgentProfileReadiness
{
    private const PHONE_PATTERN = '/^(?:08|628)[0-9]{8,12}$/';
    private const PLACEHOLDER_NAME_PATTERN = '/\b(?:qa|test(?:ing)?|dummy|demo|sample|placeholder|user|unknown|agen)\b/i';

    /**
     * Return validation errors that make an agent profile unsuitable for manual registration.
     * Email and account approval are intentionally outside this check.
     *
     * @return array<string, string>
     */
    public function issues(User $agent, ?string $name = null, ?string $phone = null): array
    {
        $name = trim((string) ($name ?? $agent->name));
        $phone = trim((string) ($phone ?? $agent->phone));
        $issues = [];

        if ($name === '' || preg_match(self::PLACEHOLDER_NAME_PATTERN, $name)) {
            $issues['name'] = 'Nama profil harus memakai nama asli sesuai KTP.';
        }

        if (!preg_match(self::PHONE_PATTERN, $phone)) {
            $issues['phone'] = 'Nomor WhatsApp harus memakai format Indonesia yang valid (08 atau 628).';
        } elseif ($this->looksLikePlaceholderPhone($phone)) {
            $issues['phone'] = 'Ganti nomor contoh dengan nomor WhatsApp aktif milik Anda.';
        } elseif ($this->phoneUsedByAnotherUser($agent, $phone)) {
            $issues['phone'] = 'Nomor WhatsApp sudah digunakan akun lain.';
        }

        return $issues;
    }

    public function redirectMessage(array $issues): string
    {
        $reasons = implode(' ', array_values($issues));

        return 'Profil Agen belum lengkap untuk mendaftarkan jamaah. ' . $reasons . ' Perbarui profil di Pengaturan Akun lalu coba lagi.';
    }

    private function looksLikePlaceholderPhone(string $phone): bool
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';
        $national = str_starts_with($digits, '62')
            ? substr($digits, 2)
            : (str_starts_with($digits, '0') ? substr($digits, 1) : $digits);

        return in_array($digits, ['081234567890', '6281234567890', '081111111111', '628111111111'], true)
            || (bool) preg_match('/^([0-9])\1{8,}$/', $national);
    }

    private function phoneUsedByAnotherUser(User $agent, string $phone): bool
    {
        $canonical = $this->canonicalPhone($phone);
        $digitsExpression = "REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(phone, '+', ''), ' ', ''), '-', ''), '(', ''), ')', ''), '.', '')";
        $isSqlite = \Illuminate\Support\Facades\DB::getDriverName() === 'sqlite';
        $canonicalExpression = $isSqlite
            ? "CASE WHEN SUBSTR({$digitsExpression}, 1, 2) = '08' THEN '62' || SUBSTR({$digitsExpression}, 2) WHEN SUBSTR({$digitsExpression}, 1, 1) = '8' THEN '62' || {$digitsExpression} ELSE {$digitsExpression} END"
            : "CASE WHEN LEFT({$digitsExpression}, 2) = '08' THEN CONCAT('62', SUBSTRING({$digitsExpression}, 2)) WHEN LEFT({$digitsExpression}, 1) = '8' THEN CONCAT('62', {$digitsExpression}) ELSE {$digitsExpression} END";

        return User::query()
            ->where('id', '!=', $agent->id)
            ->whereNotNull('phone')
            ->whereRaw("{$canonicalExpression} = ?", [$canonical])
            ->exists();
    }

    private function canonicalPhone(string $phone): string
    {
        $digits = preg_replace('/[^0-9]/', '', $phone) ?? '';

        if (str_starts_with($digits, '08')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }
}
