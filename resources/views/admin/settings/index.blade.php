<x-layouts.admin title="Pengaturan Sistem — PT. Zein Internasional">
    <div class="space-y-6 max-w-4xl" x-data="{
        dpPercent: {{ old('dp_percentage', $dpPercentage ?? 30) }},
        formatRupiah(num) {
            return new Intl.NumberFormat('id-ID').format(Math.round(num));
        },
        calculateExample(total) {
            const raw = total * (this.dpPercent / 100);
            return Math.round(raw / 1000) * 1000;
        }
    }">
        {{-- Header --}}
        <div>
            <h1 class="text-2xl font-bold text-ink tracking-tight">Pengaturan Sistem</h1>
            <p class="text-sm text-text-body">Konfigurasi parameter global operasional dan batas perhitungan keuangan.</p>
        </div>

        {{-- Form Pengaturan --}}
        <form action="{{ route('admin.settings.update') }}" method="POST" class="space-y-6">
            @csrf

            {{-- Card Parameter Pembayaran & DP --}}
            <div class="bg-white rounded-2xl border border-border p-6 shadow-xs space-y-6">
                <div class="flex items-start justify-between border-b border-border pb-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 rounded-xl bg-status-success-bg text-status-success flex items-center justify-center shrink-0 font-bold">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-base font-bold text-ink">Parameter Pembayaran Uang Muka (DP)</h2>
                            <p class="text-xs text-text-body">Tentukan persentase DP minimum yang otomatis dihitung dari total harga tagihan booking.</p>
                        </div>
                    </div>
                    <span class="px-2.5 py-1 rounded-full text-[11px] font-bold bg-sage text-primary border border-border-strong">
                        Keuangan
                    </span>
                </div>

                {{-- Input Persentase DP --}}
                <div class="space-y-2">
                    <label for="dp_percentage" class="block text-xs font-bold text-ink uppercase tracking-wider">
                        Persentase DP Minimum (%) <span class="text-status-danger">*</span>
                    </label>
                    <div class="max-w-xs relative">
                        <input type="number" 
                               id="dp_percentage" 
                               name="dp_percentage" 
                               x-model.number="dpPercent"
                               min="1" 
                               max="100" 
                               step="1"
                               required
                               class="w-full px-4 py-2.5 pr-10 border border-border rounded-xl text-sm font-bold text-ink focus:outline-none focus:ring-2 focus:ring-primary/20 focus:border-primary transition-colors">
                        <span class="absolute right-3.5 top-1/2 -translate-y-1/2 text-sm font-bold text-text-body select-none pointer-events-none">
                            %
                        </span>
                    </div>
                    @error('dp_percentage')
                        <p class="text-xs text-status-danger font-medium">{{ $message }}</p>
                    @enderror
                    <p class="text-xs text-text-body">
                        Nilai default sistem adalah <strong>30%</strong>. Nilai ini akan dipakai untuk mengisi otomatis nominal pembayaran bertipe "DP".
                    </p>
                </div>

                {{-- Live Preview Simulasi --}}
                <div class="p-4 rounded-xl bg-paper border border-border space-y-2">
                    <span class="text-[11px] font-bold uppercase tracking-wider text-text-body block">Simulasi Perhitungan Real-Time:</span>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                        <div class="bg-white p-3 rounded-lg border border-border">
                            <span class="text-[10px] text-text-body block">Total Tagihan Rp 25.000.000</span>
                            <strong class="text-status-success text-sm block mt-0.5" x-text="'Rp ' + formatRupiah(calculateExample(25000000))"></strong>
                        </div>
                        <div class="bg-white p-3 rounded-lg border border-border">
                            <span class="text-[10px] text-text-body block">Total Tagihan Rp 35.000.000</span>
                            <strong class="text-status-success text-sm block mt-0.5" x-text="'Rp ' + formatRupiah(calculateExample(35000000))"></strong>
                        </div>
                        <div class="bg-white p-3 rounded-lg border border-border">
                            <span class="text-[10px] text-text-body block">Total Tagihan Rp 70.000.000 (2 Jamaah)</span>
                            <strong class="text-status-success text-sm block mt-0.5" x-text="'Rp ' + formatRupiah(calculateExample(70000000))"></strong>
                        </div>
                    </div>
                    <p class="text-[11px] text-text-body">
                        * Perhitungan selalu dibulatkan ke kelipatan ribuan terdekat agar nominal transfer rapi tanpa sen rupiah ganjil.
                    </p>
                </div>

                {{-- Penjelasan Alur Formulir --}}
                <div class="p-4 rounded-xl bg-status-success-bg/60 border border-status-success-border/80 text-status-success text-xs space-y-1.5">
                    <div class="flex items-center gap-1.5 font-bold text-status-success">
                        <svg class="w-4 h-4 text-status-success" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11.25 11.25l.041-.02a.75.75 0 011.063.852l-.708 2.836a.75.75 0 001.063.853l.041-.021M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9-3.75h.008v.008H12V8.25z"/>
                        </svg>
                        <span>Area yang Menggunakan Persentase Ini:</span>
                    </div>
                    <ul class="list-disc list-inside space-y-1 text-status-success/90 pl-1">
                        <li><strong>Panel Admin:</strong> Otomatis terisi di modal <em>Catat Pembayaran Langsung</em> saat memilih opsi Uang Muka (DP).</li>
                        <li><strong>Panel Agen:</strong> Otomatis terisi di formulir <em>Catat Pembayaran Jamaah</em> saat memilih opsi Uang Muka (DP).</li>
                        <li><strong>Portal Jamaah:</strong> Otomatis terisi di formulir <em>Pembayaran Uang Muka (DP)</em> saat jamaah mengunggah bukti transfer.</li>
                        <li><strong>Fleksibel:</strong> Nominal pada masing-masing form tetap <strong>dapat diedit manual</strong> oleh admin/agen/jamaah jika ada penyesuaian nominal aktual.</li>
                    </ul>
                </div>
            </div>

            {{-- Action Buttons --}}
            <div class="flex justify-end gap-3">
                <button type="submit" 
                        class="px-5 py-2.5 bg-primary hover:bg-ink text-white font-bold rounded-xl text-xs sm:text-sm shadow-xs transition-colors flex items-center gap-2 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5"/>
                    </svg>
                    <span>Simpan Pengaturan</span>
                </button>
            </div>
        </form>

        @if(auth()->user()->isSuperAdmin())
        <form action="{{ route('admin.settings.commission-rules.update') }}" method="POST" class="space-y-4 rounded-2xl border border-border bg-white p-5 sm:p-6">
            @csrf
            <div>
                <h2 class="text-lg font-bold text-ink">Aturan Komisi Agen per Paket</h2>
                <p class="mt-1 text-xs leading-5 text-text-body">Komisi tetap berupa perkiraan sampai pendaftaran lunas. Nominal tetap dihitung per pendaftaran; persentase dihitung dari total harga booking. Isi aturan sesuai kebijakan yang telah disetujui.</p>
            </div>
            <div class="overflow-x-auto rounded-xl border border-border">
                <table class="w-full min-w-[700px] text-left text-xs">
                    <thead class="bg-paper text-text-body"><tr><th class="p-3">Paket</th><th class="p-3">Jenis</th><th class="p-3">Nilai</th><th class="p-3">Aktif</th></tr></thead>
                    <tbody class="divide-y divide-border">
                        @forelse($packages as $package)
                            @php($rule = $package->agentCommissionRule)
                            <tr>
                                <td class="p-3 font-semibold text-ink">{{ $package->name }}</td>
                                <td class="p-3"><select name="rules[{{ $package->id }}][type]" class="rounded-lg border border-border-strong px-3 py-2"><option value="fixed" @selected(old('rules.'.$package->id.'.type', $rule?->type ?? 'fixed') === 'fixed')>Nominal per pendaftaran</option><option value="percentage" @selected(old('rules.'.$package->id.'.type', $rule?->type ?? 'fixed') === 'percentage')>Persentase total booking</option></select></td>
                                <td class="p-3"><input type="number" min="0" step="0.01" name="rules[{{ $package->id }}][value]" value="{{ old('rules.'.$package->id.'.value', $rule?->value ?? 0) }}" class="w-40 rounded-lg border border-border-strong px-3 py-2"><span class="ml-1 text-text-body">Rp / %</span></td>
                                <td class="p-3"><label class="inline-flex items-center gap-2"><input type="checkbox" name="rules[{{ $package->id }}][is_active]" value="1" @checked(old('rules.'.$package->id.'.is_active', $rule?->is_active ?? false))> Aktif</label></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="p-5 text-center text-text-body">Belum ada paket untuk diatur.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @error('rules.*.value')<p class="text-xs text-status-danger">{{ $message }}</p>@enderror
            <div class="flex justify-end"><button class="rounded-xl bg-primary px-5 py-2.5 text-xs font-bold text-white">Simpan Aturan Komisi</button></div>
        </form>
        @endif
    </div>
</x-layouts.admin>
