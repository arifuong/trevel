{{-- Summary Cards --}}
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3.5 sm:gap-4 mb-5" style="animation: fadeSlideUp 0.3s ease both">
    <div class="bg-white rounded-2xl border border-border-strong p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Total Jamaah</span>
            <span class="text-2xl font-extrabold text-primary mt-0.5 block leading-tight">{{ $summary['totalMembers'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Jiwa/Pax terdaftar</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-warning-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-warning uppercase tracking-wider block font-bold">Calon</span>
            <span class="text-2xl font-extrabold text-status-warning mt-0.5 block leading-tight">{{ $summary['calon'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Belum terkonfirmasi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-warning-bg text-status-warning flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" aria-hidden="true" viewBox="0 0 24 24" fill="none"><circle cx="12" cy="12" r="10" fill="currentColor"/><path d="M12 6.5v5.8l3.8 2.2" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"/></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-success-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-success uppercase tracking-wider block font-bold">Terkonfirmasi</span>
            <span class="text-2xl font-extrabold text-status-success mt-0.5 block leading-tight">{{ $summary['terkonfirmasi'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Jamaah resmi</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-status-danger-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-status-danger uppercase tracking-wider block font-bold">Batal</span>
            <span class="text-2xl font-extrabold text-status-danger mt-0.5 block leading-tight">{{ $summary['batal'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Pendaftaran dibatalkan</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-status-danger-bg text-status-danger flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-border p-4 flex items-center justify-between shadow-2xs">
        <div>
            <span class="text-[10px] sm:text-[11px] text-primary uppercase tracking-wider block font-bold">Sudah Berangkat</span>
            <span class="text-2xl font-extrabold text-ink mt-0.5 block leading-tight">{{ $summary['sudah_berangkat'] }}</span>
            <span class="text-[10px] text-text-body/70 block mt-0.5">Berangkat / selesai</span>
        </div>
        <div class="w-8 h-8 rounded-xl bg-sage text-primary flex items-center justify-center shrink-0">
            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24" aria-hidden="true"><path d="M2.5 19h19v2h-19v-2zm19.57-9.36c-.21-.8-1.04-1.28-1.84-1.06L14.92 10l-6.9-6.43-1.93.51 4.14 7.17-4.97 1.33-1.97-1.54-1.45.39 2.59 4.49c.15.26.42.42.7.42.08 0 .16-.01.24-.03l5.66-1.53 4.35-1.16 3.93-1.06c.81-.23 1.28-1.05 1.07-1.85z"/></svg>
        </div>
    </div>
</div>

{{-- Filter & Tabel --}}
<div class="bg-white rounded-2xl border border-border shadow-2xs overflow-hidden">
    <div class="p-3.5 sm:p-4 border-b border-border bg-paper">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-2.5">
            {{-- Pencarian --}}
            <div class="relative sm:col-span-2">
                <input type="text"
                       x-model="search"
                       @input.debounce.350ms="applyFilters()"
                       placeholder="Cari nama jamaah, nomor paspor, atau nama agen..."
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
            <div>
                <select x-model="packageId"
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Paket</option>
                    @foreach($allPackages as $pkg)
                        <option value="{{ $pkg->id }}" {{ request('package_id') == $pkg->id ? 'selected' : '' }}>
                            {{ $pkg->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            {{-- Filter Status --}}
            <div>
                <select x-model="statusGroup"
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Status</option>
                    <option value="calon" {{ request('status_group') === 'calon' ? 'selected' : '' }}>Calon</option>
                    <option value="terkonfirmasi" {{ request('status_group') === 'terkonfirmasi' ? 'selected' : '' }}>Terkonfirmasi</option>
                    <option value="batal" {{ request('status_group') === 'batal' ? 'selected' : '' }}>Batal</option>
                    <option value="sudah_berangkat" {{ request('status_group') === 'sudah_berangkat' ? 'selected' : '' }}>Sudah Berangkat</option>
                </select>
            </div>

            {{-- Filter Agen --}}
            <div>
                <select x-model="agentId"
                        @change="applyFilters()"
                        class="w-full px-3 py-2 rounded-xl border border-border text-xs text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-all bg-white font-medium cursor-pointer">
                    <option value="">Semua Agen</option>
                    @foreach($allAgents as $ag)
                        <option value="{{ $ag->id }}" {{ request('agent_id') == $ag->id ? 'selected' : '' }}>
                            {{ $ag->name }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="px-4 py-2 bg-sage/50 border-b border-border flex flex-wrap items-center justify-between gap-1 text-xs text-text-body">
        <div class="flex items-center gap-2">
            <span class="w-2 h-2 rounded-full bg-status-success"></span>
            <span class="font-bold text-primary">Data per Jamaah:</span>
            <span>Nomor paspor ditampilkan penuh untuk kebutuhan operasional internal.</span>
        </div>
        <div class="text-[11px] font-medium text-primary">
            Menampilkan {{ $members->total() }} data jamaah
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-xs sm:text-sm">
            <thead class="bg-sage text-ink uppercase text-[10px] sm:text-[11px] font-bold tracking-wider border-b border-border">
                <tr>
                    <th class="py-3 px-3 sm:px-5 w-10 text-center">No</th>
                    <th class="py-3 px-3 sm:px-4">Nama Jamaah</th>
                    <th class="py-3 px-3 sm:px-4">Kontak</th>
                    <th class="py-3 px-3 sm:px-4">Paket</th>
                    <th class="py-3 px-3 sm:px-4 text-center">Tanggal Daftar</th>
                    <th class="py-3 px-3 sm:px-4 text-center">Status</th>
                    <th class="py-3 px-3 sm:px-4">Agen</th>
                    <th class="py-3 px-3 sm:px-5 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-border">
                @forelse($members as $idx => $m)
                    @php
                        $reg = $m->registration;
                        $groupKey = $reg ? ($statusGroupByCode[$reg->status] ?? null) : null;
                        $groupLabels = [
                            'calon' => 'Calon',
                            'terkonfirmasi' => 'Terkonfirmasi',
                            'batal' => 'Batal',
                            'sudah_berangkat' => 'Sudah Berangkat',
                        ];
                        $groupLabel = $groupKey ? ($groupLabels[$groupKey] ?? ucfirst($groupKey)) : ($reg->status_label ?? '-');
                        $groupClass = match ($groupKey) {
                            'calon' => 'bg-status-warning-bg text-status-warning border-status-warning-border',
                            'terkonfirmasi' => 'bg-status-success-bg text-status-success border-status-success-border',
                            'batal' => 'bg-status-danger-bg text-status-danger border-status-danger-border',
                            'sudah_berangkat' => 'bg-sage text-primary border-border-strong',
                            default => 'bg-sage text-text-body border-border',
                        };
                        $agentLabel = 'Langsung / Tanpa Agen';
                        $agentCode = null;
                        if ($reg) {
                            if ($reg->agent) {
                                $agentLabel = $reg->agent->name;
                                $agentCode = $reg->agent->agent_code ?? null;
                            } elseif ($reg->creator && $reg->creator->role === 'agen') {
                                $agentLabel = $reg->creator->name;
                                $agentCode = $reg->creator->agent_code ?? null;
                            }
                        }
                    @endphp
                    <tr class="hover:bg-paper transition-colors">
                        <td class="py-3 px-3 sm:px-5 text-center text-text-body font-semibold">
                            {{ $members->firstItem() + $idx }}
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <div class="font-bold text-ink">{{ $m->name }}</div>
                            <div class="text-[10px] text-text-body font-mono">
                                Paspor: {{ $m->no_passport ?: '-' }}
                            </div>
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <div class="font-medium text-ink">{{ $reg->user->phone ?? '-' }}</div>
                            <div class="text-[10px] text-text-body truncate max-w-[160px]">{{ $reg->user->email ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            <div class="font-semibold text-ink">{{ $reg->package->name ?? '-' }}</div>
                            <div class="text-[10px] text-text-body">
                                {{ $reg->packageVariant->name ?? 'Standar' }} &bull; Kamar {{ ucfirst($reg->room_type ?? 'Quad') }}
                            </div>
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                            <div class="font-medium text-ink">{{ $reg->created_at ? $reg->created_at->format('d/m/Y') : '-' }}</div>
                            <div class="text-[10px] text-text-body font-mono">{{ $reg->registration_number ?? '-' }}</div>
                        </td>
                        <td class="py-3 px-3 sm:px-4 text-center whitespace-nowrap">
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[10px] font-bold border {{ $groupClass }}">
                                {{ $groupLabel }}
                            </span>
                        </td>
                        <td class="py-3 px-3 sm:px-4">
                            @if($agentLabel === 'Langsung / Tanpa Agen')
                                <span class="text-text-muted text-[11px]">Langsung / Tanpa Agen</span>
                            @else
                                <div class="font-semibold text-ink">{{ $agentLabel }}</div>
                                @if($agentCode)
                                    <div class="text-[10px] text-text-body font-mono">{{ $agentCode }}</div>
                                @endif
                            @endif
                        </td>
                        <td class="py-3 px-3 sm:px-5 text-right whitespace-nowrap">
                            <a href="{{ route('admin.registrations.show', $reg->id) }}"
                               class="inline-flex items-center gap-1 px-2 py-1 rounded-lg text-xs font-bold text-primary bg-sage hover:bg-border-strong transition-colors">
                                <span>Periksa</span>
                                <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/></svg>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="py-12 text-center text-text-body">
                            <div class="w-12 h-12 rounded-2xl bg-sage text-text-body flex items-center justify-center mx-auto mb-3">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z" /></svg>
                            </div>
                            <p class="font-semibold text-sm text-ink">Tidak Ada Data Jamaah</p>
                            <p class="text-xs mt-1">Tidak ditemukan data jamaah dengan kriteria filter yang dipilih.</p>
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
