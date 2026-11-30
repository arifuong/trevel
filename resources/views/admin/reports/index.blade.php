<x-layouts.admin :title="'Laporan & Rekapitulasi — Admin PT. Zein Internasional'">

    {{-- Header --}}
    <div class="mb-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3" style="animation: fadeSlideUp 0.35s ease both">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <a href="{{ route('admin.dashboard') }}" class="text-xs font-semibold text-[#526057] hover:text-[#1B3B2B] transition-colors">
                    Dashboard
                </a>
                <span class="text-xs text-[#526057]/50">&bull;</span>
                <span class="text-xs font-semibold text-[#1B3B2B]">Laporan & Rekap</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-bold text-[#12271E] tracking-tight">
                Laporan & Rekapitulasi
            </h1>
            <p class="text-xs sm:text-sm text-[#526057] mt-0.5">
                Monitoring pendaftaran jamaah, mutasi arus kas, kelengkapan berkas, manifest rombongan, dan rekapitulasi performa paket.
            </p>
        </div>
    </div>

    {{-- Filter Periode BERSAMA (Di Luar Tab, Persisten Saat Ganti Jenis Laporan) --}}
    <x-period-filter :filterData="$periodData" :exportCsvUrl="$exportCsvUrl" :exportPdfUrl="$exportPdfUrl" />

    {{-- Container Tab Laporan --}}
    <div x-data="reportApp()" class="relative">
        
        {{-- Navigasi 7 Tab Laporan Terpadu --}}
        <div class="flex items-center gap-1.5 p-1.5 bg-[#F4F6F2] rounded-2xl border border-[#E0E7DC] overflow-x-auto text-xs font-semibold mb-5 shadow-2xs scrollbar-thin">
            
            {{-- Tab 1: Pendaftaran Jamaah --}}
            <button type="button" 
                    @click="switchTab('pendaftaran')"
                    :class="activeTab === 'pendaftaran' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/></svg>
                <span>1. Pendaftaran</span>
            </button>

            {{-- Tab 2: Data Jamaah --}}
            <button type="button" 
                    @click="switchTab('data-jamaah')"
                    :class="activeTab === 'data-jamaah' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                <span>2. Data Jamaah</span>
            </button>

            {{-- Tab 3: Pembayaran & Piutang --}}
            <button type="button" 
                    @click="switchTab('pembayaran')"
                    :class="activeTab === 'pembayaran' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M2.25 18.75a60.07 60.07 0 0115.797 2.101c.727.198 1.453-.342 1.453-1.096V18.75M3.75 4.5v.75A.75.75 0 013 6H2.25m0 0v10.5m0-10.5h19.5m0 0v10.5m-19.5 0a.75.75 0 00.75.75h.75m0 0v.75m0-1.5h16.5m0 0v.75m-16.5-.75V6m16.5 0v10.5m0 0a.75.75 0 01-.75.75h-.75" /></svg>
                <span>3. Pembayaran</span>
            </button>

            {{-- Tab 4: Kelengkapan Dokumen --}}
            <button type="button" 
                    @click="switchTab('dokumen')"
                    :class="activeTab === 'dokumen' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z" /></svg>
                <span>4. Dokumen</span>
            </button>

            {{-- Tab 5: Kesiapan Keberangkatan --}}
            <button type="button" 
                    @click="switchTab('kesiapan')"
                    :class="activeTab === 'kesiapan' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                <span>5. Kesiapan</span>
            </button>

            {{-- Tab 6: Manifest Keberangkatan --}}
            <button type="button" 
                    @click="switchTab('manifest')"
                    :class="activeTab === 'manifest' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 12L3.269 3.126A59.768 59.768 0 0121.485 12 59.77 59.77 0 013.27 20.876L5.999 12zm0 0h7.5"/></svg>
                <span>6. Manifest</span>
            </button>

            {{-- Tab 7: Rekapitulasi Eksekutif --}}
            <button type="button" 
                    @click="switchTab('rekapitulasi')"
                    :class="activeTab === 'rekapitulasi' ? 'bg-[#1B3B2B] text-white shadow-xs' : 'text-[#526057] hover:text-[#12271E] hover:bg-white/70'"
                    class="px-3.5 py-2.5 rounded-xl transition-all flex items-center gap-2 cursor-pointer whitespace-nowrap">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 013 19.875v-6.75zM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V8.625zM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 01-1.125-1.125V4.125z" /></svg>
                <span>7. Rekapitulasi</span>
            </button>
        </div>

        {{-- Loading Spinner Overlay Saat Transisi --}}
        <div x-show="loading" 
             x-cloak 
             class="absolute inset-0 bg-white/70 backdrop-blur-2xs flex flex-col items-center justify-center rounded-2xl z-20 transition-all min-h-[300px]">
            <div class="w-8 h-8 rounded-full border-3 border-[#E0E7DC] border-t-[#1B3B2B] animate-spin mb-2"></div>
            <span class="text-xs font-bold text-[#1B3B2B]">Memuat data laporan...</span>
        </div>

        {{-- Area Konten Tab Dinamis --}}
        <div id="report-tab-container">
            @include('admin.reports.partials.' . str_replace('-', '_', $tab))
        </div>

    </div>

    @push('scripts')
    <script>
        function reportApp() {
            return {
                activeTab: '{{ $tab }}',
                search: '{{ request('search') }}',
                packageId: '{{ request('package_id') }}',
                packageType: '{{ request('package_type') }}',
                gender: '{{ request('gender') }}',
                status: '{{ request('status') }}',
                paymentStatus: '{{ request('payment_status') }}',
                docStatus: '{{ request('doc_status') }}',
                readinessStatus: '{{ request('readiness_status') }}',
                source: '{{ request('source') }}',
                agentId: '{{ request('agent_id') }}',
                loading: false,

                switchTab(tabName) {
                    if (this.activeTab === tabName) return;
                    this.loading = true;
                    const params = new URLSearchParams(window.location.search);
                    params.set('tab', tabName);
                    params.delete('page');
                    params.delete('search');
                    // Reset filter spesifik tab saat beralih jenis laporan
                    params.delete('package_id');
                    params.delete('package_type');
                    params.delete('gender');
                    params.delete('status');
                    params.delete('payment_status');
                    params.delete('doc_status');
                    params.delete('readiness_status');
                    params.delete('source');
                    params.delete('agent_id');

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                },

                applyFilters() {
                    this.loading = true;
                    const params = new URLSearchParams(window.location.search);
                    params.set('tab', this.activeTab);

                    if (this.search && this.search.trim().length > 0) {
                        params.set('search', this.search.trim());
                    } else {
                        params.delete('search');
                    }

                    if (this.packageId) {
                        params.set('package_id', this.packageId);
                    } else {
                        params.delete('package_id');
                    }

                    if (this.packageType) {
                        params.set('package_type', this.packageType);
                    } else {
                        params.delete('package_type');
                    }

                    if (this.gender) {
                        params.set('gender', this.gender);
                    } else {
                        params.delete('gender');
                    }

                    if (this.status) {
                        params.set('status', this.status);
                    } else {
                        params.delete('status');
                    }

                    if (this.paymentStatus) {
                        params.set('payment_status', this.paymentStatus);
                    } else {
                        params.delete('payment_status');
                    }

                    if (this.docStatus) {
                        params.set('doc_status', this.docStatus);
                    } else {
                        params.delete('doc_status');
                    }

                    if (this.readinessStatus) {
                        params.set('readiness_status', this.readinessStatus);
                    } else {
                        params.delete('readiness_status');
                    }

                    if (this.source) {
                        params.set('source', this.source);
                    } else {
                        params.delete('source');
                    }

                    if (this.agentId) {
                        params.set('agent_id', this.agentId);
                    } else {
                        params.delete('agent_id');
                    }

                    params.delete('page');

                    window.location.href = `${window.location.pathname}?${params.toString()}`;
                }
            }
        }
    </script>
    @endpush

</x-layouts.admin>