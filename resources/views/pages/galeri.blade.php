<x-layouts.main :title="'Galeri Dokumentasi — PT. Zein Internasional'" :company="$company">

    {{-- ═══════════════════════════════════════════════════════════════
         1. HEADER HALAMAN (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-white" x-data="{ mediaType: 'all' }">
        <div class="border-b border-border pt-8 pb-12 sm:pb-16 bg-white">
            <div class="container-page">
                <x-breadcrumb :items="[['title' => 'Galeri Foto & Video']]" />

                <div data-reveal class="mt-6 flex flex-col md:flex-row md:items-end justify-between gap-6">
                    <div class="max-w-2xl space-y-3">
                        <p class="eyebrow">Dokumentasi</p>
                        <h1 class="display-1 text-ink">
                            Momen Ibadah &amp; Kebersamaan Jamaah
                        </h1>
                        <p class="text-sm text-text-body leading-relaxed">
                            Kumpulan foto dan dokumentasi kegiatan manasik, pelaksanaan ibadah di Makkah &amp; Madinah, hingga napak tilas sejarah Islam.
                        </p>
                    </div>

                    {{-- Tab Filter Tipe Media (Semua / Foto / Video) --}}
                    <div class="flex items-center gap-1 bg-sage p-1 rounded-xl border border-border self-start md:self-auto shrink-0">
                        <button type="button" 
                                @click="mediaType = 'all'"
                                :class="mediaType === 'all' ? 'bg-primary text-white shadow-xs font-semibold' : 'text-text-body hover:text-ink font-medium'"
                                class="px-4 py-2 text-xs rounded-lg transition-all cursor-pointer">
                            Semua
                        </button>
                        <button type="button" 
                                @click="mediaType = 'photo'"
                                :class="mediaType === 'photo' ? 'bg-primary text-white shadow-xs font-semibold' : 'text-text-body hover:text-ink font-medium'"
                                class="px-4 py-2 text-xs rounded-lg transition-all cursor-pointer">
                            Foto Saja
                        </button>
                        <button type="button" 
                                @click="mediaType = 'video'"
                                :class="mediaType === 'video' ? 'bg-primary text-white shadow-xs font-semibold' : 'text-text-body hover:text-ink font-medium'"
                                class="px-4 py-2 text-xs rounded-lg transition-all cursor-pointer">
                            Video Saja
                        </button>
                    </div>
                </div>

                {{-- Baris Info Meta --}}
                <div data-reveal class="mt-8 pt-4 border-t border-border flex flex-wrap items-center justify-between text-xs text-text-body gap-2">
                    <span class="flex items-center gap-2 font-semibold text-ink">
                        <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/></svg>
                        Dokumentasi Resmi Keberangkatan PT. Zein Internasional
                    </span>
                    <span class="text-text-muted">Klik foto untuk melihat ukuran penuh / video untuk memutar</span>
                </div>
            </div>
        </div>

        {{-- ═══════════════════════════════════════════════════════════
             2. GRID FOTO & VIDEO (bg-white)
        ═══════════════════════════════════════════════════════════ --}}
        <div class="bg-white py-12 sm:py-16">
            <div class="container-page">
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-6 gap-2.5 sm:gap-3 lg:gap-3.5 items-stretch">
                    @foreach($galleries as $item)
                        @php
                            $itemType = ($item instanceof \App\Models\Gallery)
                                ? $item->type
                                : ($item['type'] ?? 'photo');
                        @endphp
                        <div class="h-full"
                             x-show="mediaType === 'all' || mediaType === '{{ $itemType }}'"
                             x-transition:enter="transition ease-out duration-200"
                             x-transition:enter-start="opacity-0 scale-95"
                             x-transition:enter-end="opacity-100 scale-100">
                            <x-gallery-item :item="$item" />
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

</x-layouts.main>

