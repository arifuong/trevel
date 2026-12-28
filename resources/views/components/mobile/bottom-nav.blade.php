@props([
    'items' => [],
    'label' => 'Navigasi bawah portal jamaah',
])

@php
    $tabs = array_values(array_filter($items, fn ($item) => !empty($item['url'])));
    $activeIndex = 0;

    // Accent bubble + page tint per tab, drawn from the jade/ink palette.
    $tabStyles = [
        'Beranda' => ['bubble' => '#1d6a4e', 'tint' => '#e4efe7'],
        'Paket' => ['bubble' => '#7c8f3b', 'tint' => '#f0f3ea'],
        'Daftar' => ['bubble' => '#14523c', 'tint' => '#e8f0eb'],
        'Riwayat' => ['bubble' => '#3e5a18', 'tint' => '#f3f6e8'],
        'Profil' => ['bubble' => '#092a1f', 'tint' => '#eef2ee'],
    ];

    $fallback = ['bubble' => '#14523c', 'tint' => '#e4efe7'];

    foreach ($tabs as $index => $tab) {
        if (!empty($tab['active'])) {
            $activeIndex = $index;
            break;
        }
    }
@endphp

@if(count($tabs))
    <div class="mtb-root md:hidden" data-mobile-tabbar aria-label="{{ $label }}">
        {{-- SVG clip path: the curved cut-out that follows the active tab --}}
        <div class="mtb-svg-container" aria-hidden="true">
            <svg viewBox="0 0 202.9 45.5" focusable="false">
                <clipPath id="mtb-menu-clip-path" clipPathUnits="objectBoundingBox" transform="scale(0.0049285362247413 0.021978021978022)">
                    <path d="M6.7,45.5c5.7,0.1,14.1-0.4,23.3-4c5.7-2.3,9.9-5,18.1-10.5c10.7-7.1,11.8-9.2,20.6-14.3c5-2.9,9.2-5.2,15.2-7 c7.1-2.1,13.3-2.3,17.6-2.1c4.2-0.2,10.5,0.1,17.6,2.1c6.1,1.8,10.2,4.1,15.2,7c8.8,5,9.9,7.1,20.6,14.3c8.3,5.5,12.4,8.2,18.1,10.5 c9.2,3.6,17.6,4.2,23.3,4H6.7z"></path>
                </clipPath>
            </svg>
        </div>

        <nav class="mtb-menu is-instant" data-tabbar-menu role="navigation" aria-label="{{ $label }}">
            @foreach($tabs as $index => $tab)
                @php
                    $style = $tabStyles[$tab['label']] ?? $fallback;
                    $isActive = $index === $activeIndex;
                @endphp
                <a href="{{ $tab['url'] }}"
                   class="mtb-item {{ $isActive ? 'is-active' : '' }}"
                   data-tabbar-item
                   data-bubble="{{ $style['bubble'] }}"
                   data-tint="{{ $style['tint'] }}"
                   style="--bgColorItem: {{ $style['bubble'] }};"
                   aria-label="{{ $tab['label'] }}"
                   title="{{ $tab['label'] }}"
                   @if($isActive) aria-current="page" @endif>
                    @switch($tab['label'])
                        @case('Beranda')
                            <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M15 21v-8a1 1 0 0 0-1-1h-4a1 1 0 0 0-1 1v8" />
                                <path d="M3 10a2 2 0 0 1 .709-1.528l7-5.999a2 2 0 0 1 2.582 0l7 5.999A2 2 0 0 1 21 10v9a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2z" />
                            </svg>
                            @break
                        @case('Paket')
                            <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="m7.5 4.27 9 5.15" />
                                <path d="M21 8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16Z" />
                                <path d="m3.3 7 8.7 5 8.7-5" />
                                <path d="M12 22V12" />
                            </svg>
                            @break
                        @case('Daftar')
                            <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <rect width="8" height="4" x="8" y="2" rx="1" ry="1" />
                                <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2" />
                                <path d="M12 11h4" />
                                <path d="M12 16h4" />
                                <path d="M8 11h.01" />
                                <path d="M8 16h.01" />
                            </svg>
                            @break
                        @case('Riwayat')
                            <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8" />
                                <path d="M3 3v5h5" />
                                <path d="M12 7v5l4 2" />
                            </svg>
                            @break
                        @case('Profil')
                            <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                <circle cx="12" cy="8" r="5" />
                                <path d="M20 21a8 8 0 0 0-16 0" />
                            </svg>
                            @break
                        @default
                            @if(!empty($tab['icon']) && $tab['icon'] !== '__clock__')
                                <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <path d="{{ $tab['icon'] }}" />
                                </svg>
                            @else
                                <svg class="mtb-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                                    <circle cx="12" cy="12" r="9" />
                                    <path d="M8.5 12h.01" />
                                    <path d="M12 12h.01" />
                                    <path d="M15.5 12h.01" />
                                </svg>
                            @endif
                    @endswitch
                </a>
            @endforeach

            {{-- Curved cut-out border indicator that slides under the active tab --}}
            <div class="mtb-border" data-tabbar-border aria-hidden="true"></div>
        </nav>
    </div>
@endif
