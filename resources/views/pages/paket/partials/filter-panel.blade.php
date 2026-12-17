    {{-- Panel filter katalog paket (dipakai di sidebar desktop & drawer mobile) --}}
    @php($showFilterHead = $showHead ?? true)

<div class="pl-filter">
    @if($showFilterHead)
        <div class="pl-filter-head">
            <h5>
                <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M7 12h10M10 18h4"/></svg>
                Filter Paket
            </h5>
            <button type="button" class="pl-filter-reset" @click="resetFilters()">Reset Semua</button>
        </div>
    @endif

    {{-- Kategori --}}
    <div class="pl-filter-group" :class="{ 'is-open': open.kategori }">
        <button type="button" class="pl-filter-trigger" @click="open.kategori = !open.kategori" :aria-expanded="open.kategori ? 'true' : 'false'">
            <span class="pl-filter-trigger-title">
                <span class="pl-filter-trigger-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/></svg>
                </span>
                Kategori
            </span>
            <svg class="pl-filter-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="pl-filter-body" x-show="open.kategori" x-collapse>
            <button type="button" class="pl-option" :class="{ 'is-checked': category === 'all' }" @click="category = 'all'">
                <span class="pl-radio"></span>
                <span class="pl-option-label">Semua Paket</span>
                <span class="pl-option-count">{{ $totalPackages }}</span>
            </button>
            <button type="button" class="pl-option" :class="{ 'is-checked': category === 'umrah' }" @click="category = 'umrah'">
                <span class="pl-radio"></span>
                <span class="pl-option-label">Umrah</span>
                <span class="pl-option-count">{{ $categoryCounts['umrah'] ?? 0 }}</span>
            </button>
            <button type="button" class="pl-option" :class="{ 'is-checked': category === 'haji' }" @click="category = 'haji'">
                <span class="pl-radio"></span>
                <span class="pl-option-label">Haji Khusus</span>
                <span class="pl-option-count">{{ $categoryCounts['haji'] ?? 0 }}</span>
            </button>
        </div>
    </div>

    {{-- Maskapai --}}
    @if($airlineCounts->isNotEmpty())
        <div class="pl-filter-group" :class="{ 'is-open': open.maskapai }">
            <button type="button" class="pl-filter-trigger" @click="open.maskapai = !open.maskapai" :aria-expanded="open.maskapai ? 'true' : 'false'">
                <span class="pl-filter-trigger-title">
                    <span class="pl-filter-trigger-icon">
                        <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M21 16v-2l-8-5V3.5a1.5 1.5 0 0 0-3 0V9l-8 5v2l8-2.5V19l-2 1.5V22l3.5-1 3.5 1v-1.5L13 19v-5.5l8 2.5z"/></svg>
                    </span>
                    Maskapai
                </span>
                <svg class="pl-filter-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="pl-filter-body" x-show="open.maskapai" x-collapse>
                <button type="button" class="pl-option" :class="{ 'is-checked': airline === 'all' }" @click="airline = 'all'">
                    <span class="pl-radio"></span>
                    <span class="pl-option-label">Semua Maskapai</span>
                    <span class="pl-option-count">{{ $totalPackages }}</span>
                </button>
                @foreach($airlineCounts as $airlineName => $airlineCount)
                    <button type="button" class="pl-option" :class="{ 'is-checked': airline === airlineOptions[{{ $loop->index }}] }" @click="airline = airlineOptions[{{ $loop->index }}]">
                        <span class="pl-radio"></span>
                        <span class="pl-option-label" title="{{ $airlineName }}">{{ $airlineName }}</span>
                        <span class="pl-option-count">{{ $airlineCount }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Durasi --}}
    @if($durationCounts->isNotEmpty())
        <div class="pl-filter-group" :class="{ 'is-open': open.durasi }">
            <button type="button" class="pl-filter-trigger" @click="open.durasi = !open.durasi" :aria-expanded="open.durasi ? 'true' : 'false'">
                <span class="pl-filter-trigger-title">
                    <span class="pl-filter-trigger-icon">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5V12l3 1.75"/></svg>
                    </span>
                    Durasi
                </span>
                <svg class="pl-filter-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
            </button>
            <div class="pl-filter-body" x-show="open.durasi" x-collapse>
                <button type="button" class="pl-option" :class="{ 'is-checked': duration === 'all' }" @click="duration = 'all'">
                    <span class="pl-radio"></span>
                    <span class="pl-option-label">Semua Durasi</span>
                    <span class="pl-option-count">{{ $totalPackages }}</span>
                </button>
                @foreach($durationCounts as $durationLabel => $durationCount)
                    <button type="button" class="pl-option" :class="{ 'is-checked': duration === durationOptions[{{ $loop->index }}] }" @click="duration = durationOptions[{{ $loop->index }}]">
                        <span class="pl-radio"></span>
                        <span class="pl-option-label">{{ $durationLabel }}</span>
                        <span class="pl-option-count">{{ $durationCount }}</span>
                    </button>
                @endforeach
            </div>
        </div>
    @endif

    {{-- Harga --}}
    <div class="pl-filter-group" :class="{ 'is-open': open.harga }">
        <button type="button" class="pl-filter-trigger" @click="open.harga = !open.harga" :aria-expanded="open.harga ? 'true' : 'false'">
            <span class="pl-filter-trigger-title">
                <span class="pl-filter-trigger-icon">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="8.25"/><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 14.25 14.5 9.25M9.25 9.5h.01M14.75 14.5h.01"/></svg>
                </span>
                Harga Maksimal
            </span>
            <svg class="pl-filter-chevron" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6"/></svg>
        </button>
        <div class="pl-filter-body" x-show="open.harga" x-collapse>
            <div class="pl-price-range">
                <div class="pl-price-vals">
                    <span>{{ $lowestPriceLabel }}</span>
                    <span x-text="formatRp(maxPrice)">{{ $priceMaxLabel }}</span>
                </div>
                <input type="range" min="0" :max="priceCap" step="{{ $priceStep }}" x-model.number="maxPrice" aria-label="Harga maksimal paket">
            </div>
        </div>
    </div>
</div>
