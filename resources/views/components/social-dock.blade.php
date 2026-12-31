@props(['company' => null])

@php
    $igUrl = $company['social_media']['instagram'] ?? 'https://www.instagram.com/zeintour_official/';
    $ytUrl = $company['social_media']['youtube'] ?? 'https://www.youtube.com/@ZEINTV7';
    $fbUrl = $company['social_media']['facebook'] ?? 'https://id-id.facebook.com/PTZeinInternasional/';
    $ttUrl = $company['social_media']['tiktok'] ?? 'https://www.tiktok.com/@zeintourofficial?_r=1&_t=ZS-9CgCwtOnf7J';

    $socials = [
        [
            'name' => 'Instagram',
            'aria' => 'Instagram Zein Tour',
            'url' => $igUrl,
            'desktop_bg' => 'from-pink-600 via-purple-600 to-orange-500 group-hover:from-pink-500 group-hover:via-purple-500 group-hover:to-orange-400',
            'mobile_bg' => 'from-pink-600 via-purple-600 to-orange-500',
            'icon' => '<path d="M12 2.16c3.2 0 3.58.01 4.85.07 3.25.15 4.77 1.69 4.92 4.92.06 1.27.07 1.65.07 4.85s-.01 3.58-.07 4.85c-.15 3.23-1.67 4.77-4.92 4.92-1.27.06-1.65.07-4.85.07s-3.58-.01-4.85-.07c-3.26-.15-4.77-1.7-4.92-4.92C2.17 15.58 2.16 15.2 2.16 12s.01-3.58.07-4.85c.15-3.23 1.67-4.77 4.92-4.92C8.42 2.17 8.8 2.16 12 2.16Zm0 1.8c-3.15 0-3.5.01-4.74.07-2.4.11-3.52 1.24-3.63 3.63-.06 1.24-.07 1.6-.07 4.74s.01 3.5.07 4.74c.11 2.39 1.23 3.52 3.63 3.63 1.24.06 1.6.07 4.74.07s3.5-.01 4.74-.07c2.39-.11 3.52-1.24 3.63-3.63.06-1.24.07-1.6.07-4.74s-.01-3.5-.07-4.74c-.11-2.39-1.24-3.52-3.63-3.63-1.24-.06-1.6-.07-4.74-.07Zm0 3.06a4.98 4.98 0 1 1 0 9.96 4.98 4.98 0 0 1 0-9.96Zm0 1.8a3.18 3.18 0 1 0 0 6.36 3.18 3.18 0 0 0 0-6.36Zm5.2-2.05a1.16 1.16 0 1 1 0 2.32 1.16 1.16 0 0 1 0-2.32Z"/>',
        ],
        [
            'name' => 'YouTube',
            'aria' => 'YouTube Zein TV',
            'url' => $ytUrl,
            'desktop_bg' => 'from-red-600 to-red-500 group-hover:from-red-500 group-hover:to-red-400',
            'mobile_bg' => 'from-red-600 to-red-500',
            'icon' => '<path d="M23.5 6.19a3.02 3.02 0 0 0-2.12-2.14C19.5 3.55 12 3.55 12 3.55s-7.5 0-9.38.5A3.02 3.02 0 0 0 .5 6.19C0 8.07 0 12 0 12s0 3.93.5 5.81a3.02 3.02 0 0 0 2.12 2.14c1.88.5 9.38.5 9.38.5s7.5 0 9.38-.5a3.02 3.02 0 0 0 2.12-2.14C24 15.93 24 12 24 12s0-3.93-.5-5.81ZM9.55 15.57V8.43L15.82 12l-6.27 3.57Z"/>',
        ],
        [
            'name' => 'Facebook',
            'aria' => 'Facebook PT. Zein Internasional',
            'url' => $fbUrl,
            'desktop_bg' => 'from-blue-600 to-blue-400 group-hover:from-blue-500 group-hover:to-blue-300',
            'mobile_bg' => 'from-blue-600 to-blue-400',
            'icon' => '<path d="M24 12.07C24 5.44 18.63.07 12 .07S0 5.44 0 12.07c0 5.99 4.39 10.95 10.13 11.85v-8.38H7.08v-3.47h3.05V9.43c0-3.01 1.79-4.67 4.53-4.67 1.31 0 2.68.24 2.68.24v2.95h-1.5c-1.5 0-1.96.93-1.96 1.87v2.25h3.33l-.53 3.47h-2.8v8.38C19.61 23.02 24 18.06 24 12.07Z"/>',
        ],
        [
            'name' => 'TikTok',
            'aria' => 'TikTok Zein Tour',
            'url' => $ttUrl,
            'desktop_bg' => 'from-zinc-900 to-zinc-700 group-hover:from-zinc-800 group-hover:to-zinc-600',
            'mobile_bg' => 'from-zinc-900 to-zinc-700',
            'icon' => '<path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1v-3.5a6.37 6.37 0 0 0-.79-.05A6.34 6.34 0 0 0 3.15 15.3a6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.73a8.19 8.19 0 0 0 4.76 1.52v-3.4a4.85 4.85 0 0 1-1-.16Z"/>',
        ],
    ];
@endphp

<!-- ===== Social Links Dock: Desktop View ===== -->
<nav aria-label="Media sosial" class="fixed right-0 bottom-6 z-40 hidden flex-col items-end lg:flex print:hidden">
    <ul class="flex flex-col items-end space-y-2">
        @foreach ($socials as $social)
            <li class="group">
                <a href="{{ $social['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ $social['aria'] }}"
                   class="relative mr-[-104px] flex h-10 w-36 items-center gap-3 overflow-hidden rounded-l-lg border border-r-0 border-white/15 bg-white pr-3.5 pl-3 shadow-md transition-all duration-300 ease-out group-hover:mr-0 hover:shadow-lg">
                    <div class="absolute inset-0 bg-gradient-to-l {{ $social['desktop_bg'] }} opacity-95 transition-all duration-300"></div>
                    <svg class="relative z-10 h-4 w-4 shrink-0 text-white drop-shadow-sm transition-transform duration-300 group-hover:scale-110"
                         fill="currentColor"
                         viewBox="0 0 24 24"
                         aria-hidden="true">
                        {!! $social['icon'] !!}
                    </svg>
                    <span class="relative z-10 text-xs font-semibold tracking-wide whitespace-nowrap text-white transition-all duration-300 group-hover:tracking-wider">
                        {{ $social['name'] }}
                    </span>
                </a>
            </li>
        @endforeach
    </ul>
</nav>

<!-- ===== Social Links Dock: Mobile Floating Dock ===== -->
<div x-data="{ open: false }"
     @keydown.escape.window="open = false"
     class="fixed right-5 bottom-5 z-50 lg:hidden print:hidden">
    <!-- Overlay Backdrop -->
    <div x-show="open"
         x-cloak
         x-transition:enter="transition-opacity ease-out duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-in duration-150"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="open = false"
         class="fixed inset-0 bg-white/60 backdrop-blur-sm"></div>

    <div class="relative">
        <!-- Floating Icons Stack -->
        <div class="absolute right-0 bottom-15 flex flex-col-reverse gap-2.5 transition-all duration-300"
             :class="open ? 'opacity-100 translate-y-0 pointer-events-auto' : 'opacity-0 translate-y-6 pointer-events-none'">
            @foreach (array_reverse($socials) as $index => $social)
                <a href="{{ $social['url'] }}"
                   target="_blank"
                   rel="noopener noreferrer"
                   aria-label="{{ $social['aria'] }}"
                   class="group relative ml-auto"
                   style="transition-delay: {{ $index * 40 }}ms;">
                    <div class="flex h-11 w-11 items-center justify-center rounded-full border border-white/20 bg-gradient-to-br {{ $social['mobile_bg'] }} shadow-md transition-transform duration-300 hover:scale-110">
                        <svg class="h-[18px] w-[18px] text-white" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            {!! $social['icon'] !!}
                        </svg>
                    </div>
                    <div class="pointer-events-none absolute top-1/2 right-13 -translate-y-1/2 rounded-md bg-ink px-2.5 py-1 text-[11px] font-medium whitespace-nowrap text-white opacity-0 shadow-md transition-opacity group-hover:opacity-100">
                        {{ $social['name'] }}
                        <div class="absolute top-1/2 -right-1 h-2 w-2 -translate-y-1/2 rotate-45 bg-ink"></div>
                    </div>
                </a>
            @endforeach
        </div>

        <!-- Floating Action Button -->
        <button type="button"
                @click="open = !open"
                :aria-expanded="open.toString()"
                aria-label="Toggle tautan media sosial"
                class="relative flex h-12 w-12 cursor-pointer items-center justify-center overflow-hidden rounded-full border border-white/15 bg-ink text-white shadow-lg transition-all duration-300 hover:bg-primary active:scale-95">
            <svg x-show="!open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <circle cx="18" cy="5" r="3" />
                <circle cx="6" cy="12" r="3" />
                <circle cx="18" cy="19" r="3" />
                <line x1="8.59" y1="13.51" x2="15.42" y2="17.49" />
                <line x1="15.41" y1="6.51" x2="8.59" y2="10.49" />
            </svg>
            <svg x-show="open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18" />
                <line x1="6" y1="6" x2="18" y2="18" />
            </svg>
        </button>
    </div>
</div>
