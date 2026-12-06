<x-layouts.main :title="'Legalitas & Izin Resmi — PT. ZEIN INTERNASIONAL (ZEIN TOUR)'" :company="$company">

    {{-- ═══════════════════════════════════════════════════════════════
         1. HEADER HALAMAN & IDENTITAS PERUSAHAAN (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <div class="bg-white border-b border-border pt-8 pb-14 sm:pb-20">
        <div class="container-page">
            <x-breadcrumb :items="[['title' => 'Legalitas & Izin Resmi']]" />

            <div data-reveal class="max-w-3xl mt-6 space-y-4">
                <p class="eyebrow">Legalitas &amp; Perizinan Resmi</p>
                <h1 class="display-1 text-ink">
                    Kepastian Hukum &amp; Izin Resmi Kemenag RI
                </h1>
                <p class="text-sm text-text-body leading-relaxed">
                    PT. ZEIN INTERNASIONAL (Merek Usaha: ZEIN TOUR) adalah penyelenggara perjalanan ibadah Umrah dan Haji Khusus resmi yang berlandaskan hukum sah, terdaftar di Kementerian Agama Republik Indonesia, Kemenkumham RI, dan sistem perizinan berusaha nasional.
                </p>
            </div>

            <!-- Ringkasan Identitas Perusahaan -->
            <div data-reveal class="mt-8 bg-white rounded-2xl border border-border p-6 sm:p-8 shadow-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 text-xs">
                    <div>
                        <span class="text-[10px] uppercase font-semibold tracking-[0.12em] text-text-muted block mb-0.5">Nama Perusahaan</span>
                        <strong class="text-sm font-display font-semibold text-ink block">PT. ZEIN INTERNASIONAL</strong>
                        <span class="text-[11px] text-text-body">Merek Usaha: <strong>ZEIN TOUR</strong></span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-semibold tracking-[0.12em] text-text-muted block mb-0.5">Pimpinan Perusahaan</span>
                        <strong class="text-sm font-display font-semibold text-ink block">H. ZENAL ABIDIN, M.Si</strong>
                        <span class="text-[11px] text-text-body">Direktur Utama</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-semibold tracking-[0.12em] text-text-muted block mb-0.5">Izin Umrah (PPIU)</span>
                        <strong class="text-xs font-mono font-semibold num text-primary block">NOMOR U.255 TAHUN 2020</strong>
                        <span class="text-[11px] text-text-body">Kementerian Agama RI</span>
                    </div>
                    <div>
                        <span class="text-[10px] uppercase font-semibold tracking-[0.12em] text-text-muted block mb-0.5">Izin Haji Khusus (PIHK)</span>
                        <strong class="text-xs font-mono font-semibold num text-primary block">NOMOR 599 TAHUN 2021</strong>
                        <span class="text-[11px] text-text-body">Kementerian Agama RI</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ═══════════════════════════════════════════════════════════════
         2. DAFTAR DOKUMEN LEGALITAS RESMI (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section bg-white border-b border-border">
        <div class="container-page">
            
            <div data-reveal class="text-center max-w-2xl mx-auto mb-14">
                <h2 class="display-2 text-ink">
                    Dokumen Legalitas &amp; SK Perizinan
                </h2>
                <p class="text-sm text-text-body mt-3 leading-relaxed">
                    Data resmi kepemilikan izin, akreditasi, akta pendirian, dan perizinan berusaha PT. ZEIN INTERNASIONAL.
                </p>
            </div>

            <div data-reveal-stagger="70" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($legalities as $legality)
                    <div data-reveal-child class="panel p-6 sm:p-7 hover:border-border-strong hover:shadow-md transition-all duration-300 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <span class="badge badge-ink">
                                    {{ $legality['badge'] }}
                                </span>
                                <svg class="w-4 h-4 text-primary" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                            </div>
                            <h3 class="font-display text-base font-semibold text-ink mb-1">{{ $legality['title'] }}</h3>
                            <p class="text-xs font-mono font-semibold num text-primary mb-3">{{ $legality['number'] }}</p>
                            <p class="text-xs text-text-body leading-relaxed">{{ $legality['description'] }}</p>
                        </div>
                        <div class="pt-4 mt-4 border-t border-border flex items-center justify-between text-xs text-text-muted">
                            <span>Status:</span>
                            <span class="text-primary font-semibold">Aktif &amp; Terverifikasi</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         3. PRINSIP 5 PASTI UMRAH (bg-white)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="section bg-white border-b border-border">
        <div class="container-page">
            <div data-reveal class="max-w-2xl mb-14">
                <h2 class="display-2 text-ink">
                    Komitmen 5 Pasti Umrah
                </h2>
                <p class="text-sm text-text-body mt-2 leading-relaxed">
                    Kami menerapkan 5 pilar kepastian yang diwajibkan oleh Kementerian Agama RI demi keamanan seluruh jamaah.
                </p>
            </div>

            <div data-reveal-stagger="70" class="space-y-4">
                @php
                    $pastiList = [
                        [
                            'num' => '01',
                            'title' => 'Pasti Travelnya Berizin',
                            'desc' => 'PT. ZEIN INTERNASIONAL memiliki izin operasional resmi PPIU NOMOR U.255 TAHUN 2020 dan PIHK NOMOR 599 TAHUN 2021 dari Kementerian Agama RI yang dapat diverifikasi secara publik melalui Siskopatuh.'
                        ],
                        [
                            'num' => '02',
                            'title' => 'Pasti Jadwal Keberangkatannya',
                            'desc' => 'Jadwal tanggal dan jam keberangkatan telah ditetapkan sejak awal pendaftaran. Jamaah mendapatkan kepastian maskapai dan nomor penerbangan sebelum pelunasan.'
                        ],
                        [
                            'num' => '03',
                            'title' => 'Pasti Terbangnya & Maskapainya',
                            'desc' => 'Tiket pesawat menggunakan penerbangan langsung (Direct Flight) dengan maskapai ternama seperti Saudia Airlines, Garuda Indonesia, dan Turkish Airlines.'
                        ],
                        [
                            'num' => '04',
                            'title' => 'Pasti Hotelnya & Lokasinya',
                            'desc' => 'Nama hotel di Makkah dan Madinah tertulis jelas dalam akad, dengan standar bintang 4 atau 5 di area ring 1 pelataran masjid.'
                        ],
                        [
                            'num' => '05',
                            'title' => 'Pasti Visanya',
                            'desc' => 'Pengurusan Visa Umrah dan Visa Haji Mujamalah diproses langsung melalui sistem resmi Kedutaan Besar Kerajaan Arab Saudi dan terdaftar di e-Hajj.'
                        ],
                    ];
                @endphp

                @foreach($pastiList as $pasti)
                    <div data-reveal-child class="bg-white rounded-2xl border border-border p-6 shadow-xs hover:shadow-sm transition-all duration-300 flex items-start gap-5">
                        <span class="font-display text-3xl sm:text-4xl font-semibold num text-primary/30 tracking-tight leading-none shrink-0 pt-0.5" aria-hidden="true">
                            {{ $pasti['num'] }}
                        </span>
                        <div class="flex-1">
                            <h3 class="font-display text-base sm:text-lg font-semibold text-ink mb-1.5">{{ $pasti['title'] }}</h3>
                            <p class="text-xs sm:text-sm text-text-body leading-relaxed">{{ $pasti['desc'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- ═══════════════════════════════════════════════════════════════
         4. VERIFIKASI DOKUMEN / BANNER CTA (bg-ink)
    ═══════════════════════════════════════════════════════════════ --}}
    <section class="py-20 bg-ink text-white">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center space-y-5">
            <h2 class="display-2 text-white">
                Ingin Cek Validitas Izin Kami di Kemenag RI?
            </h2>
            <p class="text-sm text-white/75 leading-relaxed max-w-2xl mx-auto">
                Silakan hubungi customer service kami atau kunjungi kantor pusat kami untuk melihat berkas legalitas asli, SK Akreditasi, dan MoU hotel resmi.
            </p>
            <div class="pt-4 flex flex-col sm:flex-row items-center justify-center gap-3.5">
                <a href="{{ route('kontak') }}" class="btn btn-lg bg-white text-ink hover:bg-sage w-full sm:w-auto">
                    Kunjungi Kantor Kami
                </a>
                <a href="https://wa.me/{{ $company['whatsapp'] ?? '6281222222562' }}?text=Assalamu%27alaikum,%20saya%20ingin%20meminta%20informasi%20legalitas%20PT.%20Zein%20Internasional" 
                   target="_blank" 
                   rel="noopener noreferrer"
                   class="w-full sm:w-auto inline-flex items-center justify-center px-7 py-3.5 rounded-full text-xs sm:text-sm font-medium text-white bg-white/10 hover:bg-white/20 border border-white/30 transition-colors">
                    Hubungi via WhatsApp
                </a>
            </div>
        </div>
    </section>

</x-layouts.main>
