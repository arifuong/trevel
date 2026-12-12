@props([
    'action',
    'label' => 'Keluar',
    'title' => null,
    'buttonClass' => '',
    'heading' => 'Keluar dari akun?',
    'description' => 'Anda akan mengakhiri sesi ini dan kembali ke halaman masuk.',
])

<div x-data="logoutDialog" class="inline-flex">
    <button type="button"
            x-on:click="openDialog"
            class="{{ $buttonClass }}"
            title="{{ $title ?? $label }}"
            aria-label="{{ $label }}"
            aria-haspopup="dialog">
        {{ $slot }}
    </button>

    <template x-teleport="body">
        <div x-show="open"
             x-cloak
             x-id="['logout-title', 'logout-desc']"
             x-transition.opacity.duration.150ms
             class="fixed inset-0 z-[120] flex items-end justify-center p-4 sm:items-center sm:p-6"
             @keydown.tab="trapFocus($event)"
             @keydown.escape.prevent="closeDialog">
            {{-- Latar gelap: klik di luar popup menutup dialog --}}
            <div class="absolute inset-0 bg-ink/60"
                 @click="closeDialog"
                 aria-hidden="true"></div>

            <div x-ref="panel"
                 role="dialog"
                 aria-modal="true"
                 :aria-labelledby="$id('logout-title')"
                 :aria-describedby="$id('logout-desc')"
                 x-transition:enter="transition ease-out duration-150 motion-reduce:transition-none"
                 x-transition:enter-start="opacity-0 translate-y-2 sm:translate-y-0 sm:scale-95"
                 x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave="transition ease-in duration-100 motion-reduce:transition-none"
                 x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                 x-transition:leave-end="opacity-0 translate-y-2 sm:translate-y-0 sm:scale-95"
                 class="relative w-full rounded-2xl border border-border bg-white p-5 shadow-xl sm:max-w-sm sm:p-6">
                <div class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-status-danger-bg text-status-danger">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0l3 3m-3-3h12.75"/>
                    </svg>
                </div>

                <h2 :id="$id('logout-title')" class="mt-3 text-center text-base font-bold text-ink">
                    {{ $heading }}
                </h2>
                <p :id="$id('logout-desc')" class="mt-1.5 text-center text-sm leading-relaxed text-text-body">
                    {{ $description }}
                </p>

                <form method="POST" action="{{ $action }}" class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end" @submit="submitting = true">
                    @csrf
                    <button type="button"
                            data-logout-initial
                            @click="closeDialog"
                            class="inline-flex min-h-11 items-center justify-center rounded-xl border border-border-strong bg-white px-4 text-sm font-semibold text-text-body transition-colors hover:bg-canvas focus:outline-none focus-visible:ring-2 focus-visible:ring-primary/30">
                        Batal
                    </button>
                    <button type="submit"
                            :disabled="submitting"
                            class="inline-flex min-h-11 items-center justify-center gap-2 rounded-xl bg-status-danger px-4 text-sm font-bold text-white transition-colors hover:bg-status-danger/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-status-danger/40 disabled:cursor-not-allowed disabled:opacity-60">
                        <svg x-show="submitting" x-cloak class="h-4 w-4 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v4a4 4 0 00-4 4H4z"></path>
                        </svg>
                        <span x-text="submitting ? 'Keluar...' : 'Ya, Keluar'">Ya, Keluar</span>
                    </button>
                </form>
            </div>
        </div>
    </template>
</div>
