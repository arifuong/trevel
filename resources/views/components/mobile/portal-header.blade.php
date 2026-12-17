@props([
    'profileUrl',
    'avatarUrl' => null,
    'initials' => 'U',
    'helpUrl' => null,
])

<div class="md:hidden flex h-14 items-center justify-between px-4">
    <div class="flex items-center gap-2">
        <button type="button" @click="mobileSidebarOpen = true" class="inline-flex h-11 w-11 items-center justify-center rounded-md text-white/80 transition-colors hover:bg-white/10 hover:text-white" :aria-expanded="mobileSidebarOpen ? 'true' : 'false'" aria-controls="mobile-sidebar" aria-label="Buka menu">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" d="M4 7h16M4 12h16M4 17h16"/></svg>
        </button>

        <a href="{{ route('home') }}" class="flex min-h-11 items-center" aria-label="Kembali ke beranda Zein Tour">
            <img src="{{ asset('images/logo-zein.webp') }}" alt="Zein Tour" class="h-7 w-auto brightness-0 invert object-contain" width="96" height="28">
        </a>
    </div>

    <div class="flex items-center gap-1">
        @if($helpUrl)
            <a href="{{ $helpUrl }}" target="_blank" rel="noopener noreferrer" class="inline-flex h-11 w-11 items-center justify-center rounded-md text-white/75 transition-colors hover:bg-white/10 hover:text-white" aria-label="Hubungi bantuan">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M8.625 12a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H8.25m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0H12m4.125 0a.375.375 0 11-.75 0 .375.375 0 01.75 0zm0 0h-.375M21 12c0 4.556-4.03 8.25-9 8.25a9.764 9.764 0 01-2.555-.337A5.972 5.972 0 015.41 20.97a.75.75 0 01-.84-.84 5.97 5.97 0 001.057-3.035C4.606 15.688 4 13.928 4 12c0-4.556 4.03-8.25 9-8.25s9 3.694 9 8.25z"/></svg>
            </a>
        @endif

        <a href="{{ $profileUrl }}" class="inline-flex h-11 w-11 items-center justify-center rounded-md text-white" aria-label="Buka profil">
            <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full border border-white/15 bg-white/10 text-[11px] font-semibold">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Foto profil" class="h-full w-full object-cover">
                @else
                    {{ $initials }}
                @endif
            </span>
        </a>
    </div>
</div>
