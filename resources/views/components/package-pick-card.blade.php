@props(['package', 'detailAction' => null, 'selectedExpr' => null])

@php
    $variants = $package->variants ?? collect();
    $firstVariant = $variants->first();

    $thumb = $package->thumbnail;
    $isLocalImg = str_contains($thumb, '/img/');
    $baseImgUrl = strtok($thumb, '?');

    $depDateRaw = $firstVariant?->departure_date ?? $package->departure_date;
    $depShort = $depDateRaw
        ? \Illuminate\Support\Carbon::parse($depDateRaw)->translatedFormat('d M')
        : '-';

    $durationRaw = trim((string) ($package->duration ?? ''));
    $durationLabel = $durationRaw !== ''
        ? (preg_match('/hari/i', $durationRaw) ? $durationRaw : $durationRaw . ' Hari')
        : '-';

    $airlineModel = $firstVariant?->airlines?->first();
    $airlineLabel = $firstVariant?->airlines_display ?: ($airlineModel?->name ?: '');
    $airlineLogo = null;
    if ($airlineModel) {
        if (!empty($airlineModel->logo)) {
            $airlineLogo = \App\Helpers\ImageHelper::url($airlineModel->logo);
        } else {
            $code = strtoupper((string) ($airlineModel->code ?? ''));
            $fallbackByCode = [
                'SV' => 'images/saudia.webp',
                'GA' => 'images/garuda-indonesia.svg',
                'QR' => 'images/Qatar Airways.webp',
                'EK' => 'images/Emirates.webp',
                'WY' => 'images/oman-air.svg',
                'TK' => 'images/turkish-airlines.webp',
                'EY' => 'images/Etihad Airways.webp',
                'JT' => 'images/lion-air.svg',
            ];
            $path = $fallbackByCode[$code] ?? null;
            if (!$path) {
                $lowerName = strtolower((string) ($airlineModel->name ?? ''));
                foreach ([
                    'saudia' => 'images/saudia.webp',
                    'garuda indonesia' => 'images/garuda-indonesia.svg',
                    'qatar airways' => 'images/Qatar Airways.webp',
                    'emirates' => 'images/Emirates.webp',
                    'oman air' => 'images/oman-air.svg',
                    'turkish airlines' => 'images/turkish-airlines.webp',
                    'etihad airways' => 'images/Etihad Airways.webp',
                    'lion air' => 'images/lion-air.svg',
                ] as $needle => $candidate) {
                    if (str_contains($lowerName, $needle)) {
                        $path = $candidate;
                        break;
                    }
                }
            }
            if ($path) {
                $airlineLogo = asset($path);
            }
        }
    }

    $hotelMakkah = $firstVariant?->hotelMakkah?->name ?: ($package->hotel_makkah ?? '-');
    $hotelMadinah = $firstVariant?->hotelMadinah?->name ?: ($package->hotel_madinah ?? '-');

    $priceLabel = $package->lowest_price_formatted ?: '-';
    $seatsLeft = (int) ($package->remaining_quota ?? $package->seats_available ?? 0);
    $isSoldOut = $seatsLeft <= 0 && ($package->remaining_quota !== null || !empty($package->is_sold_out));
@endphp

@once
    <style>
        .pick-pl-card {
            display: flex;
            flex-direction: column;
            min-width: 0;
            height: 100%;
            overflow: hidden;
            border: 1px solid #e7ece9;
            border-radius: 16px;
            background: #fff;
            text-align: left;
            box-shadow: 0 1px 2px rgba(8, 36, 26, .03);
            transition: transform .28s ease, box-shadow .28s ease, border-color .28s ease;
            cursor: pointer;
        }
        .pick-pl-card:hover {
            transform: translateY(-3px);
            border-color: rgba(20, 82, 60, .32);
            box-shadow: 0 16px 34px rgba(8, 36, 26, .11);
        }
        .pick-pl-card.is-selected {
            border-color: #14523c;
            box-shadow: 0 0 0 2px rgba(20, 82, 60, .22), 0 14px 28px rgba(8, 36, 26, .1);
        }
        .pick-pl-card-img {
            position: relative;
            overflow: hidden;
            aspect-ratio: 1 / 1;
            width: 100%;
            background: #f0f4f1;
        }
        .pick-pl-card-img > img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            object-position: center;
            transition: transform .55s ease;
        }
        .pick-pl-card:hover .pick-pl-card-img > img {
            transform: scale(1.045);
        }
        .pick-pl-card-img::after {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(180deg, rgba(8, 36, 26, .18) 0%, rgba(8, 36, 26, 0) 32%, rgba(8, 36, 26, 0) 54%, rgba(8, 36, 26, .62) 100%);
            pointer-events: none;
        }
        .pick-pl-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            z-index: 2;
            padding: 4px 9px;
            border: 1px solid rgba(255, 255, 255, .28);
            border-radius: 999px;
            background: rgba(217, 231, 172, .92);
            -webkit-backdrop-filter: blur(8px);
            backdrop-filter: blur(8px);
            color: #143d2c;
            font-size: 9.5px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
            line-height: 1.3;
        }
        .pick-pl-badge.is-red {
            border-color: rgba(255, 255, 255, .25);
            background: rgba(160, 48, 64, .92);
            color: #fff;
        }
        .pick-pl-info-bar {
            position: absolute;
            left: 9px;
            right: 9px;
            bottom: 9px;
            z-index: 2;
            display: flex;
            flex-wrap: wrap;
            gap: 5px;
        }
        .pick-pl-pill {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 5px 11px;
            border: 1px solid rgba(255, 255, 255, .38);
            border-radius: 999px;
            background:
                linear-gradient(120deg, rgba(255, 255, 255, .28) 0%, rgba(255, 255, 255, 0) 45%),
                rgba(86, 98, 106, .5);
            -webkit-backdrop-filter: blur(10px) saturate(150%);
            backdrop-filter: blur(10px) saturate(150%);
            box-shadow:
                inset 0 1px 0 rgba(255, 255, 255, .45),
                inset 0 -1px 1px rgba(0, 0, 0, .12),
                0 4px 12px rgba(8, 36, 26, .2);
            color: #fff;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
            text-shadow: 0 1px 2px rgba(0, 0, 0, .25);
        }
        .pick-pl-pill svg {
            width: 13px;
            height: 13px;
            color: #f4c552;
            flex-shrink: 0;
            filter: drop-shadow(0 1px 1px rgba(0, 0, 0, .2));
        }
        .pick-pl-card-body {
            display: flex;
            flex: 1;
            flex-direction: column;
            min-width: 0;
            padding: 13px 14px 14px;
        }
        .pick-pl-title {
            display: -webkit-box;
            margin: 0;
            overflow: hidden;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 2;
            font-size: 15px;
            font-weight: 700;
            line-height: 1.35;
            color: #111e18;
            transition: color .2s;
        }
        .pick-pl-card:hover .pick-pl-title {
            color: #14523c;
        }
        .pick-pl-chips {
            display: flex;
            flex-wrap: wrap;
            gap: 6px;
            margin-top: 9px;
        }
        .pick-pl-chip {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            max-width: 100%;
            padding: 5px 12px 5px 7px;
            border: 1px solid #dce4f2;
            border-radius: 999px;
            background: #f6f8fc;
            font-size: 12px;
            font-weight: 500;
            color: #526985;
            line-height: 1.2;
        }
        .pick-pl-chip.is-plain {
            padding-left: 8px;
        }
        .pick-pl-chip.is-warn {
            border-color: rgba(180, 83, 9, .2);
            background: rgba(245, 158, 11, .1);
            color: #b45309;
        }
        .pick-pl-chip-logo {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 28px;
            height: 18px;
            border-radius: 2px;
            background: transparent;
            overflow: hidden;
            flex-shrink: 0;
        }
        .pick-pl-chip-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }
        .pick-pl-chip-text {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .pick-pl-hotels {
            display: flex;
            flex-direction: column;
            gap: 5px;
            margin: 10px 0 12px;
        }
        .pick-pl-hotel-row {
            display: flex;
            align-items: center;
            gap: 6px;
            min-width: 0;
            font-size: 11px;
            color: #6d7a73;
        }
        .pick-pl-hotel-row svg {
            width: 13px;
            height: 13px;
            flex-shrink: 0;
            color: #14523c;
            opacity: .8;
        }
        .pick-pl-hotel-row span {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        .pick-pl-footer {
            display: flex;
            align-items: flex-end;
            justify-content: space-between;
            gap: 10px;
            margin-top: auto;
            padding-top: 12px;
            border-top: 1px solid #e7ece9;
        }
        .pick-pl-price-box {
            min-width: 0;
        }
        .pick-pl-price-lbl {
            display: block;
            margin-bottom: 2px;
            font-size: 10px;
            color: #6d7a73;
        }
        .pick-pl-price {
            display: block;
            font-size: 15.5px;
            font-weight: 700;
            letter-spacing: -.02em;
            color: #0d3b2b;
            line-height: 1.15;
            white-space: nowrap;
        }
        .pick-pl-price small {
            margin-left: 2px;
            font-size: 10px;
            font-weight: 500;
            letter-spacing: 0;
            color: #6d7a73;
        }
        .pick-pl-detail-btn {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            flex-shrink: 0;
            padding: 8px 12px;
            border-radius: 10px;
            background: #14523c;
            color: #fff;
            font-size: 11.5px;
            font-weight: 700;
            line-height: 1.2;
            transition: background .2s, transform .2s;
        }
        .pick-pl-detail-btn svg {
            width: 12px;
            height: 12px;
            transition: transform .2s;
        }
        .pick-pl-card:hover .pick-pl-detail-btn {
            background: #0d3b2b;
        }
        .pick-pl-card:hover .pick-pl-detail-btn svg {
            transform: translateX(2px);
        }
    </style>
@endonce

<div role="button" tabindex="0"
     @keydown.enter.prevent.self="$el.click()"
     @keydown.space.prevent.self="$el.click()"
     {{ $attributes->merge(['class' => 'pick-pl-card focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/30']) }}>
    <div class="pick-pl-card-img">
        <img src="{{ $isLocalImg ? $baseImgUrl . '?w=600' : $thumb }}"
             @if($isLocalImg)
                 srcset="{{ $baseImgUrl }}?w=360 360w, {{ $baseImgUrl }}?w=480 480w, {{ $baseImgUrl }}?w=600 600w"
                 sizes="(max-width: 640px) 50vw, 300px"
             @endif
             alt="{{ $package->name }}"
             width="480" height="480" loading="lazy" decoding="async">

        @if($isSoldOut)
            <span class="pick-pl-badge is-red">Sold Out</span>
        @elseif($selectedExpr)
            <span class="pick-pl-badge" x-show="{{ $selectedExpr }}" x-cloak>Dipilih</span>
        @endif

        <div class="pick-pl-info-bar">
            <span class="pick-pl-pill">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
                {{ $depShort }}
            </span>
            <span class="pick-pl-pill">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                {{ $durationLabel }}
            </span>
        </div>
    </div>

    <div class="pick-pl-card-body">
        <h3 class="pick-pl-title">{{ $package->name }}</h3>

        <div class="pick-pl-chips">
            @if($airlineLabel !== '')
                <span class="pick-pl-chip">
                    @if(!empty($airlineLogo))
                        <span class="pick-pl-chip-logo">
                            <img src="{{ $airlineLogo }}" alt="" loading="lazy">
                        </span>
                    @endif
                    <span class="pick-pl-chip-text">{{ $airlineLabel }}</span>
                </span>
            @endif
            @if(!$isSoldOut && $seatsLeft > 0 && $seatsLeft <= 5)
                <span class="pick-pl-chip is-plain is-warn">Sisa {{ $seatsLeft }} seat</span>
            @endif
        </div>

        <div class="pick-pl-hotels">
            <div class="pick-pl-hotel-row">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5.5A1.5 1.5 0 0 1 6.5 4h6A1.5 1.5 0 0 1 14 5.5V21M14 21V10h3.5A1.5 1.5 0 0 1 19 11.5V21M7.5 8h2M7.5 11.5h2M7.5 15h2"/></svg>
                <span title="{{ $hotelMakkah }}">{{ $hotelMakkah }}</span>
            </div>
            <div class="pick-pl-hotel-row">
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3 21h18M5 21V5.5A1.5 1.5 0 0 1 6.5 4h6A1.5 1.5 0 0 1 14 5.5V21M14 21V10h3.5A1.5 1.5 0 0 1 19 11.5V21M7.5 8h2M7.5 11.5h2M7.5 15h2"/></svg>
                <span title="{{ $hotelMadinah }}">{{ $hotelMadinah }}</span>
            </div>
        </div>

        <div class="pick-pl-footer">
            <div class="pick-pl-price-box">
                <span class="pick-pl-price-lbl">Mulai dari</span>
                <span class="pick-pl-price">{{ $priceLabel }} <small>/ orang</small></span>
            </div>
            @if($detailAction)
                <button type="button"
                        @click.stop="{{ $detailAction }}"
                        class="pick-pl-detail-btn cursor-pointer">
                    Detail
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                </button>
            @else
                <span class="pick-pl-detail-btn">
                    Pilih
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M4 12h15m-5.5-5.5L19 12l-5.5 5.5"/></svg>
                </span>
            @endif
        </div>
    </div>
</div>
