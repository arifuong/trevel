{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Jamaah</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalMembers'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">{{ $summary['totalRegistrations'] }} pendaftaran &bull; {{ $summary['totalRegistrationsCompleted'] }} selesai</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Anggota Siap</span>
            <span class="text-2xl font-extrabold text-status-success mt-0.5 block leading-tight">{{ $summary['totalReadyMembers'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Berkas &amp; pembayaran lengkap</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Pendaftaran Siap</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalRegistrationsReady'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Semua anggota siap &bull; {{ $summary['totalRegistrationsNotReady'] }} belum</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-text-body uppercase tracking-wider block font-bold">Keberangkatan Terdekat</span>
            <span class="text-lg sm:text-xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['earliestDeparture'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Jadwal rombongan berikutnya</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"><path fill="currentColor" d="M7 2a1 1 0 0 1 1 1v1h8V3a1 1 0 1 1 2 0v1h1a3 3 0 0 1 3 3v1H2V7a3 3 0 0 1 3-3h1V3a1 1 0 0 1 1-1Z"/><path fill="currentColor" d="M2 10h20v9a3 3 0 0 1-3 3H5a3 3 0 0 1-3-3v-9Z"/><path fill="#fff" d="M7 12.5h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2zM7 16.3h2.2v2.2H7zm3.9 0h2.2v2.2h-2.2zm3.9 0H17v2.2h-2.2z"/></svg>
        </div>
    </div>
</div>

{{-- Filter & Tabel --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-2.5">
            {{-- Pencarian --}}
            <div class="relative sm:col-span-2 lg:col-span-1">
                <input type="text"
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nama jamaah, paspor, atau no. registrasi..."
                       class="w-full pl-9 pr-8 py-2 rounded-xl border border-border text-xs text-ink placeholder:text-text-muted/50 focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium">
                <svg class="w-4 h-4 text-text-body absolute left-3 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/></svg>
                <button type="button"
                        x-show="search.length > 0"
                        @click="search = ''; applyFilters()"
                        class="absolute right-2.5 top-1/2 -translate-y-1/2 text-text-muted hover:text-text-body p-0.5 cursor-pointer">
                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            {{-- Filter Paket --}}
            <select x-model="packageId"
                    @change="applyFilters()"
                    class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                <option value="">Semua Paket</option>
                @foreach($allPackages as $pkg)
                    <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>{{ $pkg->name }}</option>
                @endforeach
            </select>

            {{-- Filter Agen --}}
            <select x-model="agentId"
                    @change="applyFilters()"
                    class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                <option value="">Semua Agen</option>
                @foreach($allAgents as $ag)
                    <option value="{{ $ag->id }}" {{ request('agent_id') == $ag->id ? 'selected' : '' }}>{{ $ag->name }}</option>
                @endforeach
            </select>

            {{-- Filter Kesiapan --}}
            <select x-model="readinessStatus"
                    @change="applyFilters()"
                    class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                <option value="">Semua Status Kesiapan</option>
                <option value="belum_siap" {{ request('readiness_status') === 'belum_siap' ? 'selected' : '' }}>Hanya yang belum siap</option>
                <option value="siap" {{ request('readiness_status') === 'siap' ? 'selected' : '' }}>Pendaftaran siap</option>
                <option value="selesai" {{ request('readiness_status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>
    </div>

    {{-- Keterangan Simbol --}}
    <div class="px-4 py-2 bg-sage/50 border-b border-border flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs">
        <span class="font-bold text-primary">Petunjuk:</span>
        <span class="inline-flex items-center gap-1 text-status-success font-bold"><span class="w-4 h-4 rounded-full bg-status-success-bg flex items-center justify-center text-xs">✓</span> Valid</span>
        <span class="inline-flex items-center gap-1 text-status-warning font-bold"><span class="w-4 h-4 rounded-full bg-status-warning-bg flex items-center justify-center text-xs">⏳</span> Menunggu verifikasi</span>
        <span class="inline-flex items-center gap-1 text-status-danger font-bold"><span class="w-4 h-4 rounded-full bg-status-danger-bg flex items-center justify-center text-xs">✕</span> Ditolak</span>
        <span class="inline-flex items-center gap-1 text-text-body font-bold"><span class="w-4 h-4 rounded-full bg-sage flex items-center justify-center text-xs">—</span> Belum diunggah</span>
        <span class="inline-flex items-center gap-1 text-text-body font-medium">N/A : Tidak wajib (mis. belum menikah)</span>
    </div>

    <div class="px-4 pt-2 text-[10px] text-text-muted sm:hidden">Geser tabel ke samping untuk melihat semua kolom dokumen.</div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[980px] text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-3 w-10 text-center">No</th>
                    <th class="py-3 px-3 sm:px-4">Jamaah</th>
                    <th class="py-3 px-3">Paket</th>
                    <th class="py-3 px-3">Agen</th>
                    <th class="py-3 px-2 text-center whitespace-nowrap">Identitas<br><span class="font-normal normal-case text-[9px]">KTP/Akta/Ijazah</span></th>
                    <th class="py-3 px-2 text-center">KK</th>
                    <th class="py-3 px-2 text-center">Paspor</th>
                    <th class="py-3 px-2 text-center whitespace-nowrap">Pas Foto</th>
                    <th class="py-3 px-2 text-center whitespace-nowrap">Buku Nikah</th>
                    <th class="py-3 px-2 text-center">Vaksin</th>
                    <th class="py-3 px-2 text-center">Visa</th>
                    <th class="py-3 px-3 text-center">Perlengkapan</th>
                    <th class="py-3 px-3">Status Kesiapan</th>
                    <th class="py-3 px-3 sm:px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($members as $m)
                    @php
                        $eval = $m->doc_eval;
                        $ready = $m->readiness;
                        $agentLabel = 'Langsung / Tanpa Agen';
                        $agentCode = null;
                        if ($m->registration) {
                            if ($m->registration->agent) {
                                $agentLabel = $m->registration->agent->name;
                                $agentCode = $m->registration->agent->agent_code ?? null;
                            } elseif ($m->registration->creator && $m->registration->creator->role === 'agen') {
                                $agentLabel = $m->registration->creator->name;
                                $agentCode = $m->registration->creator->agent_code ?? null;
                            }
                        }
                        $docCell = fn($key) => $eval[$key] ?? ['symbol' => '—', 'label' => 'Belum diunggah', 'tone' => 'muted'];
                        $toneClass = function ($tone) {
                            return match ($tone) {
                                'success' => 'bg-status-success-bg text-status-success border-status-success-border',
                                'warning' => 'bg-status-warning-bg text-status-warning border-status-warning-border',
                                'danger' => 'bg-status-danger-bg text-status-danger border-status-danger-border',
                                default => 'bg-sage text-text-body border-border',
                            };
                        };
                        $regReady = $m->registration_readiness;
                        $regStatus = $regReady['display_status'] ?? ($ready['is_ready'] ? 'siap' : 'belum_siap');
                    @endphp
                    <tr class="hover:bg-paper transition-colors align-top">
                        <td class="py-3 px-3 text-center text-text-body font-semibold">{{ $loop->iteration }}</td>
                        <td class="py-3 px-3 sm:px-4">
                            <div class="font-bold text-ink">{{ $m->name }}</div>
                            <div class="text-[10px] text-text-body font-mono">Paspor: {{ $m->no_passport ?: '-' }}</div>
                            <div class="text-[10px] text-text-body font-mono">{{ $m->registration->registration_number ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-3">
                            <div class="font-semibold text-ink">{{ $m->registration->package->name ?? '-' }}</div>
                            <div class="text-[10px] text-text-body">{{ $m->registration->packageVariant->name ?? 'Standar' }}</div>
                        </td>
                        <td class="py-3 px-3">
                            @if($agentLabel === 'Langsung / Tanpa Agen')
                                <span class="text-text-muted text-[11px]">Langsung / Tanpa Agen</span>
                            @else
                                <div class="font-semibold text-ink">{{ $agentLabel }}</div>
                                @if($agentCode)
                                    <div class="text-[10px] text-text-body font-mono">{{ $agentCode }}</div>
                                @endif
                            @endif
                        </td>
                        @foreach(['identity', 'kk', 'passport', 'foto', 'marriage_book', 'vaksin', 'visa'] as $docKey)
                            @php $cell = $docCell($docKey); @endphp
                            <td class="py-3 px-2 text-center whitespace-nowrap">
                                <span class="inline-flex items-center justify-center min-w-6 h-6 px-1 rounded-md text-xs font-bold border {{ $toneClass($cell['tone'] ?? 'muted') }}"
                                      title="{{ $cell['label'] ?? '' }}">
                                    {{ $cell['symbol'] }}
                                </span>
                            </td>
                        @endforeach
                        <td class="py-3 px-3 text-center whitespace-nowrap">
                            <span class="font-bold text-text-body">-</span>
                            <div class="text-[10px] text-text-muted">belum dicatat</div>
                        </td>
                        <td class="py-3 px-3">
                            @if($regStatus === 'selesai')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-primary-light text-primary border border-border">
                                    Selesai
                                </span>
                            @elseif($regStatus === 'siap')
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-status-success-bg text-status-success border border-status-success-border">
                                    Siap
                                </span>
                                @if($regReady)
                                    <div class="text-[10px] text-text-muted mt-1 leading-snug max-w-[220px]">
                                        {{ $regReady['member_ready_count'] }}/{{ $regReady['member_total'] }} anggota siap
                                    </div>
                                @endif
                            @else
                                <span class="inline-flex items-center px-2.5 py-1 rounded-full text-[11px] font-extrabold bg-status-danger-bg text-status-danger border border-status-danger-border">
                                    Belum siap
                                </span>
                                <div class="text-[10px] text-status-danger mt-1 leading-snug max-w-[240px]">
                                    {{ $m->readiness_reasons ?: 'Berkas belum lengkap' }}
                                </div>
                            @endif
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $m->registration_id) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-bold text-primary bg-sage hover:bg-border-strong transition-colors">
                                <span>Periksa</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="14" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Tidak Ada Data Berkas</p>
                            <p class="text-xs mt-1">Tidak ditemukan jamaah dengan kriteria filter yang dipilih.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($members->hasPages())
        <div class="p-3.5 border-t border-border bg-sage/30">
            {{ $members->links() }}
        </div>
    @endif
</div>
