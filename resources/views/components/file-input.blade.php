@props([
    'label' => 'Pilih File',
    'inputLabel' => null,
    'maxSizeKb' => 10240,
    'error' => null,
    'errorKey' => null,
    'externalTrigger' => false,
    'externalPreview' => false,
    'compact' => false,
])

@php
    $accept = (string) $attributes->get('accept', '');
    $parseIniBytes = static function (?string $value): int {
        if (!$value || !preg_match('/^\s*(\d+(?:\.\d+)?)\s*([KMG]?)B?\s*$/i', $value, $matches)) {
            return 0;
        }

        $multiplier = match (strtoupper($matches[2] ?? '')) {
            'K' => 1024,
            'M' => 1024 ** 2,
            'G' => 1024 ** 3,
            default => 1,
        };

        return (int) ((float) $matches[1] * $multiplier);
    };
    $applicationMaxBytes = (int) $maxSizeKb * 1024;
    $phpUploadMaxBytes = $parseIniBytes(ini_get('upload_max_filesize'));
    $postMaxBytes = $parseIniBytes(ini_get('post_max_size'));
    $maxSizeBytes = $phpUploadMaxBytes > 0
        ? min($applicationMaxBytes, $phpUploadMaxBytes)
        : $applicationMaxBytes;
    $maxSizeMb = rtrim(rtrim(number_format($maxSizeBytes / (1024 ** 2), 2, '.', ''), '0'), '.');
    $postMaxMb = $postMaxBytes > 0
        ? rtrim(rtrim(number_format($postMaxBytes / (1024 ** 2), 2, '.', ''), '0'), '.')
        : null;
    $formatLabels = collect(explode(',', $accept))
        ->map(function (string $type): string {
            $type = trim($type);
            return match (strtolower($type)) {
                'image/jpeg' => 'JPG',
                'image/jpg' => 'JPG',
                'image/png' => 'PNG',
                'image/webp' => 'WEBP',
                'image/svg+xml' => 'SVG',
                'application/pdf' => 'PDF',
                'image/*' => 'Gambar',
                default => strtoupper(ltrim(pathinfo($type, PATHINFO_EXTENSION) ? '.' . pathinfo($type, PATHINFO_EXTENSION) : $type, '.')),
            };
        })
        ->filter()
        ->unique()
        ->values();
    $formatHint = $formatLabels->isEmpty() ? 'format sesuai petunjuk form' : $formatLabels->implode(', ');
    $inputAttributes = $attributes->except(['class', 'type', 'error-key']);
    $isDisabled = $attributes->has('disabled') || $attributes->has(':disabled');
    $serverError = $error;
    if (!$serverError && $errorKey) {
        $serverError = $errors->first($errorKey);
        if (!$serverError && str_contains($errorKey, '*')) {
            [$errorPrefix, $errorSuffix] = explode('*', $errorKey, 2);
            foreach ($errors->getMessages() as $field => $messages) {
                if (str_starts_with($field, $errorPrefix) && str_ends_with($field, $errorSuffix) && !empty($messages)) {
                    $serverError = $messages[0];
                    break;
                }
            }
        }
    }
@endphp

<div class="file-picker min-w-0 w-full {{ $isDisabled ? 'is-disabled' : '' }}"
     data-file-picker
     data-max-size-bytes="{{ $maxSizeBytes }}"
     data-post-max-size-bytes="{{ $postMaxBytes }}"
     data-accept="{{ $accept }}"
     data-external-preview="{{ $externalPreview ? 'true' : 'false' }}"
     x-init="window.initFilePicker && window.initFilePicker($el)">
    @if(!$externalTrigger)
        <label class="file-picker-trigger {{ $isDisabled ? 'is-disabled' : '' }}">
            <input type="file"
                   data-file-input-native
                   class="file-picker-native peer"
                   aria-label="{{ $inputLabel ?: $label }}"
                   x-on:change.capture="window.validateFilePicker && window.validateFilePicker($event)"
                   {{ $inputAttributes }}>
            <span class="file-picker-button">
                <svg class="file-picker-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4.5 14.5v4A1.5 1.5 0 006 20h12a1.5 1.5 0 001.5-1.5v-4"/>
                </svg>
                <span>{{ $label }}</span>
            </span>
        </label>
    @else
        <input type="file"
               data-file-input-native
               class="file-picker-native file-picker-native-external"
               aria-label="{{ $inputLabel ?: $label }}"
               x-on:change.capture="window.validateFilePicker && window.validateFilePicker($event)"
               {{ $inputAttributes }}>
        <button type="button" class="file-picker-button file-picker-external-trigger" data-file-open {{ $isDisabled ? 'disabled' : '' }}>
            <svg class="file-picker-button-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 16V4m0 0L7.5 8.5M12 4l4.5 4.5M4.5 14.5v4A1.5 1.5 0 006 20h12a1.5 1.5 0 001.5-1.5v-4"/>
            </svg>
            {{ $label }}
        </button>
    @endif

    @unless($compact)
        <div class="file-picker-details">
            <div class="file-picker-items" data-file-items aria-live="polite" aria-atomic="false">
                <p class="file-picker-empty" data-file-empty>Belum ada file</p>
            </div>
            <button type="button" class="file-picker-replace" data-file-replace hidden {{ $isDisabled ? 'disabled' : '' }}>
                Ganti
            </button>
        </div>
        <p class="file-picker-hint">Maksimal {{ $maxSizeMb }} MB · Format {{ $formatHint }}{{ $postMaxMb ? ' · Total formulir maksimal ' . $postMaxMb . ' MB' : '' }}</p>
    @endunless

    <p class="file-picker-message" data-file-message role="alert" aria-live="assertive" hidden></p>
    @if($serverError)
        <p class="file-picker-message file-picker-server-error" role="alert">{{ $serverError }}</p>
        <p class="file-picker-reselect">Pilih ulang file jika halaman dimuat kembali; browser mengosongkan pilihan file.</p>
    @endif
    {{ $slot }}
</div>
