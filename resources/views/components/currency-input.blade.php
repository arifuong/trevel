@props([
    'name',
    'id' => null,
    'value' => null,
    'label' => null,
    'placeholder' => 'Contoh: 5.000.000',
    'currency' => 'Rp',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'min' => null,
    'max' => null,
    'step' => null,
    'hint' => null,
    'error' => null,
    'class' => '',
    'inputClass' => '',
    'model' => null,
])

@php
    $id = $id ?? preg_replace('/[^a-zA-Z0-9_-]/', '_', $name);
    $rawVal = old($name, $value);
    $cleanVal = ($rawVal !== null && $rawVal !== '') ? preg_replace('/\D/', '', (string)$rawVal) : '';
    if (strlen($cleanVal) > 1) {
        $cleanVal = ltrim($cleanVal, '0') ?: '0';
    }
    $formattedVal = $cleanVal !== '' ? number_format((float)$cleanVal, 0, ',', '.') : '';
@endphp

<div class="{{ $class }}">
    @if($label)
        <label for="{{ $id }}" class="block text-[11px] font-semibold text-[#4D5E54] uppercase tracking-wider mb-1.5">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if($currency)
            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-xs sm:text-sm font-bold text-[#526057] select-none pointer-events-none">{{ $currency }}</span>
        @endif

        <input type="text"
               id="{{ $id }}"
               {{ $model ? 'x-currency=' . $model : 'x-currency' }}
               value="{{ $formattedVal }}"
               placeholder="{{ $placeholder }}"
               {{ $required ? 'required' : '' }}
               {{ $disabled ? 'disabled' : '' }}
               {{ $readonly ? 'readonly' : '' }}
               inputmode="numeric"
               autocomplete="off"
               class="w-full {{ $currency ? 'pl-11' : 'pl-4' }} pr-4 py-2.5 rounded-xl border border-[#E0E7DC] text-xs sm:text-sm font-bold text-[#12271E] focus:outline-none focus:ring-2 focus:ring-[#1B3B2B]/20 focus:border-[#1B3B2B] transition-colors {{ $inputClass }}"
               {{ $attributes->except(['name', 'id', 'value', 'label', 'placeholder', 'currency', 'required', 'disabled', 'readonly', 'min', 'max', 'step', 'hint', 'error', 'class', 'inputClass', 'model']) }}
        >

        <input type="hidden"
               name="{{ $name }}"
               id="{{ $id }}_raw"
               value="{{ $cleanVal }}"
               {{ $model ? ':value=' . $model : '' }}
               class="x-currency-raw">
    </div>

    @if($hint)
        <p class="text-[10px] sm:text-[11px] text-[#526057] mt-1">{{ $hint }}</p>
    @endif

    @if(isset($errors) && $errors->has($name))
        <p class="text-xs text-red-600 mt-1 font-medium">{{ $errors->first($name) }}</p>
    @endif
</div>
