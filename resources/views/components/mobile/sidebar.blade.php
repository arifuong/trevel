@props([
    'items' => [],
    'name' => 'Pengguna',
    'role' => 'Portal',
    'avatarUrl' => null,
    'initials' => 'U',
    'profileUrl' => '#',
    'logoutUrl' => '#',
])

<div x-show="mobileSidebarOpen" x-cloak class="fixed inset-0 z-[70] md:hidden" aria-label="Menu portal mobile">
    <div x-show="mobileSidebarOpen" x-transition.opacity class="absolute inset-0 bg-ink/60" @click="mobileSidebarOpen = false" aria-hidden="true"></div>

    <aside id="mobile-sidebar"
           x-show="mobileSidebarOpen"
           x-transition:enter="transition ease-out duration-200"
           x-transition:enter-start="-translate-x-full"
           x-transition:enter-end="translate-x-0"
           x-transition:leave="transition ease-in duration-150"
           x-transition:leave-start="translate-x-0"
           x-transition:leave-end="-translate-x-full"
           class="sidebar-scroll relative flex h-full w-[280px] max-w-[80vw] flex-col overflow-y-auto bg-ink text-white shadow-xl">
        <div class="flex items-center justify-between border-b border-white/10 px-5 py-4">
            <span class="text-sm font-semibold">Menu portal</span>
            <button type="button" @click="mobileSidebarOpen = false" class="inline-flex h-11 w-11 items-center justify-center rounded-md text-white/70 transition-colors hover:bg-white/10 hover:text-white" aria-label="Tutup menu">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 6l12 12M18 6 6 18"/></svg>
            </button>
        </div>

        <a href="{{ $profileUrl }}" @click="mobileSidebarOpen = false" class="flex items-center gap-3 border-b border-white/10 px-5 py-5 transition-colors hover:bg-white/5">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center overflow-hidden rounded-full bg-white/10 text-sm font-semibold">
                @if($avatarUrl)
                    <img src="{{ $avatarUrl }}" alt="Foto profil" class="h-full w-full object-cover">
                @else
                    {{ $initials }}
                @endif
            </span>
            <span class="min-w-0">
                <span class="block truncate text-sm font-semibold text-white">{{ $name }}</span>
                <span class="mt-0.5 block text-xs text-white/55">{{ $role }}</span>
            </span>
        </a>

        <nav class="flex-1 space-y-1 px-3 py-4" aria-label="Navigasi portal">
            @foreach($items as $item)
                <a href="{{ $item['url'] }}" @click="mobileSidebarOpen = false" class="flex min-h-11 items-center gap-3 rounded-lg px-3 text-sm font-medium transition-colors {{ !empty($item['active']) ? 'bg-white/12 text-white' : 'text-white/70 hover:bg-white/8 hover:text-white' }}" @if(!empty($item['active'])) aria-current="page" @endif>
                    @if(in_array(trim($item['icon']), ['__clock__', 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z'], true))
                        <svg class="h-5 w-5 shrink-0 {{ !empty($item['active']) ? 'text-accent' : 'text-white/50' }}" fill="none" viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    @else
                        <svg class="h-5 w-5 shrink-0 {{ !empty($item['active']) ? 'text-accent' : 'text-white/50' }}" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}"/></svg>
                    @endif
                    <span>{{ $item['label'] }}</span>
                </a>
            @endforeach
        </nav>

        <div class="border-t border-white/10 p-3">
            <x-logout
                :action="$logoutUrl"
                button-class="flex min-h-11 w-full items-center gap-3 rounded-lg px-3 text-sm font-medium text-white/70 transition-colors hover:bg-white/8 hover:text-white">
                <svg class="h-5 w-5 text-white/50" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/></svg>
                Keluar
            </x-logout>
        </div>
    </aside>
</div>
