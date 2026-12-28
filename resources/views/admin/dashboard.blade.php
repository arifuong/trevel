<x-layouts.admin :title="'Beranda Operasional - Admin PT. Zein Internasional'">

    @php
        $user = auth()->user();
        $isSuperAdmin = ($user->role ?? '') === 'super_admin';
        $roleLabel = $isSuperAdmin ? 'Super Admin' : 'Admin';
        $queueTotal = $pendingDocsCount + $pendingPaymentsCount + $pendingCancellationsCount;

        $queueItems = [
            [
                'label' => 'Verifikasi Dokumen',
                'sub' => 'Paspor, KTP, KK & dokumen jamaah',
                'count' => $pendingDocsCount,
                'url' => route('admin.registrations.index'),
                'icon' => 'doc',
            ],
            [
                'label' => 'Verifikasi Pembayaran',
                'sub' => 'Setoran DP & cicilan pelunasan',
                'count' => $pendingPaymentsCount,
                'url' => route('admin.payments.index'),
                'icon' => 'pay',
            ],
            [
                'label' => 'Validasi Pembatalan',
                'sub' => 'Pengajuan pembatalan & refund',
                'count' => $pendingCancellationsCount,
                'url' => route('admin.cancellations.index'),
                'icon' => 'cancel',
            ],
        ];

        $primaryQueue = collect($queueItems)->first(fn ($item) => $item['count'] > 0);

        $sortedPackages = $packagesSummary
            ->sortByDesc(fn ($pkg) => ($pkg->registrations_count * 100000) + $pkg->pax_count)
            ->values();
        $topPackages = $sortedPackages->take(5);

        $chartLabels = array_values($chartLabels);
        $regSeries = array_map('intval', array_values($registrationChartData));
        $paySeries = array_map('floatval', array_values($paymentChartData));
        $chartCount = max(1, count($chartLabels));
        $maxReg = max(1, $regSeries ? max($regSeries) : 0);
        $maxPay = max(1, $paySeries ? max($paySeries) : 0);
        $labelStep = (int) ceil($chartCount / 10);

        $avatarTints = ['#dcead9', '#e6e1f4', '#f7e3d6', '#d9e8ef', '#f3e6c8'];
    @endphp

    <div class="fy-dash"
         x-data="{
            mode: 'reg',
            tip: null,
            labels: {{ \Illuminate\Support\Js::from($chartLabels) }},
            regs: {{ \Illuminate\Support\Js::from($regSeries) }},
            pays: {{ \Illuminate\Support\Js::from($paySeries) }},
            maxReg: {{ $maxReg }},
            maxPay: {{ $maxPay }},
            h(i) {
                const v = this.mode === 'reg' ? this.regs[i] : this.pays[i];
                const m = this.mode === 'reg' ? this.maxReg : this.maxPay;
                return v > 0 ? Math.max(4, Math.round((v / m) * 100)) : 2;
            },
            tipText(i) {
                return this.mode === 'reg'
                    ? this.regs[i] + ' pendaftaran'
                    : 'Rp ' + Number(this.pays[i] || 0).toLocaleString('id-ID');
            }
         }">

        {{-- Header --}}
        <div class="fy-head">
            <div>
                <div class="fy-eyebrow">
                    <span class="fy-eyebrow-dot"></span>
                    Pusat Kendali &bull; {{ $roleLabel }}
                </div>
                <h1 class="fy-title">Dashboard</h1>
                <p class="fy-sub">
                    Selamat datang, {{ $user->name ?? $roleLabel }}. Pantau jamaah, pendapatan, dan paket perjalanan dalam satu tempat yang tenang.
                </p>
            </div>

            <div class="fy-head-actions">
                <a href="{{ route('admin.packages.create') }}" class="fy-btn fy-btn-primary">
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                    </svg>
                    <span>Tambah Paket</span>
                </a>
                @if($isSuperAdmin)
                    <a href="{{ route('admin.admin-users.index') }}" class="fy-btn fy-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
                        </svg>
                        <span>Kelola Akun</span>
                    </a>
                @else
                    <a href="{{ route('admin.jamaah.index') }}" class="fy-btn fy-btn-ghost">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/>
                        </svg>
                        <span>Data Peserta</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Filter periode untuk analitik --}}
        <div class="fy-period">
            <x-period-filter :filterData="$periodData" />
        </div>

        <div class="fy-grid">

            {{-- s1: Dana Masuk (hero) --}}
            <article class="fy-card fy-kpi fy-kpi-hero fy-s1" aria-label="Total dana masuk">
                <div class="fy-kpi-head">
                    <h2 class="fy-kpi-label">Dana Masuk</h2>
                    <a href="{{ route('admin.payments.index') }}" class="fy-kpi-open" aria-label="Buka verifikasi pembayaran">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8m9 0v9"/>
                        </svg>
                    </a>
                </div>
                <p class="fy-kpi-value fy-kpi-value--money">Rp {{ number_format($totalIncome, 0, ',', '.') }}</p>
                <p class="fy-kpi-note">Dana terverifikasi dari pendaftaran aktif</p>
            </article>

            {{-- s2: Sisa Tagihan --}}
            <article class="fy-card fy-kpi fy-s2" aria-label="Sisa tagihan">
                <div class="fy-kpi-head">
                    <h2 class="fy-kpi-label">Sisa Tagihan</h2>
                    <a href="{{ route('admin.payments.index') }}" class="fy-kpi-open" aria-label="Buka daftar pembayaran">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8m9 0v9"/>
                        </svg>
                    </a>
                </div>
                <p class="fy-kpi-value fy-kpi-value--money">Rp {{ number_format($totalOutstanding, 0, ',', '.') }}</p>
                <p class="fy-kpi-note">Menunggu pelunasan jamaah</p>
            </article>

            {{-- s3: Booking Aktif --}}
            <article class="fy-card fy-kpi fy-s3" aria-label="Booking aktif">
                <div class="fy-kpi-head">
                    <h2 class="fy-kpi-label">Booking Aktif</h2>
                    <a href="{{ route('admin.registrations.index') }}" class="fy-kpi-open" aria-label="Buka pendaftaran">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8m9 0v9"/>
                        </svg>
                    </a>
                </div>
                <p class="fy-kpi-value">{{ number_format($totalPendaftaran, 0, ',', '.') }}</p>
                <p class="fy-kpi-note">
                    <span class="fy-trend">{{ $totalPaketAktif }} paket</span>
                    aktif tersedia
                </p>
            </article>

            {{-- s4: Total Jamaah --}}
            <article class="fy-card fy-kpi fy-s4" aria-label="Total jamaah">
                <div class="fy-kpi-head">
                    <h2 class="fy-kpi-label">Total Jamaah</h2>
                    <a href="{{ route('admin.jamaah.index') }}" class="fy-kpi-open" aria-label="Buka data peserta">
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M7 17L17 7M17 7H8m9 0v9"/>
                        </svg>
                    </a>
                </div>
                <p class="fy-kpi-value">{{ number_format($totalJamaah, 0, ',', '.') }}</p>
                <p class="fy-kpi-note">
                    <span class="fy-trend">{{ $totalSelesai }}</span>
                    jamaah selesai berangkat
                </p>
            </article>

            {{-- an: Analitik Operasional --}}
            <section class="fy-card fy-analytics fy-an" aria-labelledby="fy-analytics-title">
                <div class="fy-analytics-top">
                    <div>
                        <h2 id="fy-analytics-title" class="fy-card-title">Analitik Operasional</h2>
                        <p class="fy-card-sub">
                            Tren {{ $periodData['label'] ?? 'periode aktif' }} &bull; interval {{ $periodData['granularity_label'] ?? 'periode' }}
                        </p>
                    </div>
                    <div class="fy-seg" role="group" aria-label="Pilih data analitik">
                        <button type="button" @click="mode = 'reg'; tip = null" :aria-pressed="(mode === 'reg').toString()">Pendaftaran</button>
                        <button type="button" @click="mode = 'pay'; tip = null" :aria-pressed="(mode === 'pay').toString()">Dana Masuk</button>
                    </div>
                </div>

                <div class="fy-bars {{ $chartCount > 16 ? 'fy-bars--dense' : '' }}"
                     :class="mode === 'pay' ? 'is-pay' : 'is-reg'"
                     style="grid-template-columns: repeat({{ $chartCount }}, minmax(0, 1fr));"
                     role="img"
                     :aria-label="mode === 'reg' ? 'Grafik jumlah pendaftaran per interval' : 'Grafik dana masuk per interval'">
                    @foreach($chartLabels as $i => $label)
                        @php
                            $shortLabel = str_contains($label, ' (')
                                ? \Illuminate\Support\Str::before($label, ' (')
                                : (str_contains($label, ', ') ? \Illuminate\Support\Str::after($label, ', ') : $label);
                        @endphp
                        <div class="fy-bar-col" :class="tip === {{ $i }} ? 'is-active' : ''"
                             @mouseenter="tip = {{ $i }}" @mouseleave="tip = null">
                            <span class="fy-bar-tip" x-show="tip === {{ $i }}" x-cloak x-text="tipText({{ $i }})"></span>
                            <div class="fy-bar-track">
                                <button type="button"
                                        class="fy-bar"
                                        :class="mode === 'reg' ? 'fy-bar--reg' : 'fy-bar--pay'"
                                        :style="{ height: h({{ $i }}) + '%' }"
                                        @click="tip = tip === {{ $i }} ? null : {{ $i }}"
                                        :aria-label="labels[{{ $i }}] + ': ' + tipText({{ $i }})"></button>
                            </div>
                            <span class="fy-bar-label" title="{{ $label }}">
                                @if($chartCount <= 10 || $i % $labelStep === 0 || $i === $chartCount - 1)
                                    {{ $shortLabel }}
                                @endif
                            </span>
                        </div>
                    @endforeach
                </div>

                <div class="fy-analytics-foot">
                    <span><span class="fy-dot-legend"></span>Total pendaftaran: <b>{{ number_format($totalPeriodRegistrations, 0, ',', '.') }}</b></span>
                    <span><span class="fy-dot-legend fy-dot-legend--pay"></span>Total dana masuk: <b>Rp {{ number_format($totalPeriodIncome, 0, ',', '.') }}</b></span>
                </div>
            </section>

            {{-- re: Perlu Tindakan --}}
            <section class="fy-card fy-action-card fy-re" aria-labelledby="fy-action-title">
                <div class="fy-card-head">
                    <h2 id="fy-action-title" class="fy-card-title">Perlu Tindakan</h2>
                    <span class="fy-count-pill {{ $queueTotal === 0 ? 'fy-count-pill--ok' : '' }}">
                        {{ $queueTotal }}
                    </span>
                </div>

                @if($queueTotal > 0)
                    <p class="fy-reminder-title">{{ $queueTotal }} antrean menunggu tinjauan</p>
                    <p class="fy-reminder-note">Selesaikan verifikasi agar proses jamaah tidak tertunda.</p>
                @else
                    <p class="fy-reminder-title">Semua antrean beres</p>
                    <p class="fy-reminder-note">Tidak ada verifikasi yang menunggu tindakan saat ini.</p>
                @endif

                <div class="fy-queue">
                    @foreach($queueItems as $item)
                        <a href="{{ $item['url'] }}" class="fy-queue-item">
                            <span class="fy-queue-icon {{ $item['count'] > 0 ? 'fy-queue-icon--warn' : '' }}">
                                @if($item['icon'] === 'doc')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z"/>
                                    </svg>
                                @elseif($item['icon'] === 'pay')
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 8.25h19.5M2.25 9h19.5m-16.5 5.25h6m-6 2.25h3m-3.75 3h15a2.25 2.25 0 002.25-2.25V6.75A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25v10.5A2.25 2.25 0 004.5 19.5z"/>
                                    </svg>
                                @else
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.75 9.75l4.5 4.5m0-4.5l-4.5 4.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                @endif
                            </span>
                            <span class="fy-queue-text">
                                <strong>{{ $item['label'] }}</strong>
                                <span>{{ $item['sub'] }}</span>
                            </span>
                            <span class="fy-queue-count {{ $item['count'] > 0 ? 'is-warn' : '' }}">{{ $item['count'] }}</span>
                        </a>
                    @endforeach
                </div>

                @if($primaryQueue)
                    <a href="{{ $primaryQueue['url'] }}" class="fy-btn fy-btn-primary">
                        <span>Tangani {{ $primaryQueue['label'] }}</span>
                        <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('admin.packages.index') }}" class="fy-btn fy-btn-ghost">
                        <span>Lihat Paket Perjalanan</span>
                    </a>
                @endif
            </section>

            {{-- pr: Ringkasan Paket --}}
            <section class="fy-card fy-pr" aria-labelledby="fy-pkg-title">
                <div class="fy-card-head">
                    <div>
                        <h2 id="fy-pkg-title" class="fy-card-title">Ringkasan Paket</h2>
                        <p class="fy-card-sub">Okupansi kursi paket teratas</p>
                    </div>
                    <a href="{{ route('admin.packages.index') }}" class="fy-chip-link">Semua Paket</a>
                </div>

                @if($topPackages->isNotEmpty())
                    <div class="fy-pkg-list">
                        @foreach($topPackages as $pkg)
                            @php
                                $fill = $pkg->quota > 0 ? min(100, round(($pkg->pax_count / $pkg->quota) * 100)) : 0;
                                $isFull = $pkg->quota > 0 && $pkg->pax_count >= $pkg->quota;
                            @endphp
                            <a href="{{ route('admin.packages.show', $pkg->id) }}" class="fy-pkg-row">
                                <span class="fy-pkg-icon" aria-hidden="true">
                                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9"/>
                                    </svg>
                                </span>
                                <span class="fy-pkg-main">
                                    <span class="fy-pkg-name">{{ $pkg->name }}</span>
                                    <span class="fy-pkg-meta">
                                        {{ $pkg->departure_date ? \Carbon\Carbon::parse($pkg->departure_date)->translatedFormat('d M Y') : 'Tanggal belum ditentukan' }}
                                        &bull; {{ $pkg->registrations_count }} pendaftaran
                                    </span>
                                </span>
                                <span class="fy-pkg-side">
                                    <span class="fy-pkg-occ {{ $isFull ? 'is-full' : '' }}">{{ $pkg->pax_count }} / {{ $pkg->quota }} kursi</span>
                                    <span class="fy-meter {{ $isFull ? 'is-full' : '' }}" aria-hidden="true">
                                        <span style="width: {{ $fill }}%"></span>
                                    </span>
                                </span>
                            </a>
                        @endforeach
                    </div>

                    @if($sortedPackages->count() > $topPackages->count())
                        <a href="{{ route('admin.packages.index') }}" class="fy-pkg-more">
                            Lihat semua {{ $sortedPackages->count() }} paket &rarr;
                        </a>
                    @endif
                @else
                    <div class="fy-empty">
                        <strong>Belum ada paket</strong>
                        Tambahkan paket perjalanan untuk mulai menerima pendaftaran.
                    </div>
                @endif
            </section>

            {{-- pg: Ringkasan Periode (swirl) --}}
            <section class="fy-card fy-swirl fy-pg" aria-labelledby="fy-swirl-title">
                <h2 id="fy-swirl-title" class="fy-card-title">Ringkasan Periode</h2>
                <p class="fy-swirl-sub">{{ $periodData['label'] ?? 'Periode aktif' }}</p>

                <div class="fy-swirl-figures">
                    <div class="fy-swirl-figure">
                        <span>Pendaftaran</span>
                        <strong>{{ number_format($totalPeriodRegistrations, 0, ',', '.') }}</strong>
                    </div>
                    <div class="fy-swirl-figure">
                        <span>Dana Masuk</span>
                        <strong class="is-money">Rp {{ number_format($totalPeriodIncome, 0, ',', '.') }}</strong>
                    </div>
                </div>

                <a href="{{ route('admin.reports.index') }}" class="fy-btn fy-btn-light">
                    <span>Buka Laporan</span>
                    <svg fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </section>

            {{-- sd: Pendaftaran Terbaru --}}
            <section class="fy-card fy-sd" aria-labelledby="fy-recent-title">
                <div class="fy-card-head">
                    <h2 id="fy-recent-title" class="fy-card-title">Pendaftaran Terbaru</h2>
                    <a href="{{ route('admin.registrations.index') }}" class="fy-chip-link">Semua</a>
                </div>

                @if($recentRegistrations->isNotEmpty())
                    <div class="fy-recent-list">
                        @foreach($recentRegistrations->take(5) as $reg)
                            @php
                                $regName = $reg->user->name ?? 'Jamaah';
                                $initials = \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($regName, 0, 2));
                                $tint = $avatarTints[$loop->index % count($avatarTints)];
                            @endphp
                            <a href="{{ route('admin.registrations.show', $reg->id) }}" class="fy-recent-item">
                                <span class="fy-avatar" style="background: {{ $tint }};" aria-hidden="true">{{ $initials }}</span>
                                <span class="fy-recent-main">
                                    <strong title="{{ $regName }}">{{ $regName }}</strong>
                                    <span class="fy-recent-meta">{{ $reg->package->name ?? '-' }} &bull; {{ $reg->members->count() }} jamaah</span>
                                </span>
                                <span class="fy-recent-badge">
                                    <x-status-badge :status="$reg->status" size="xs" />
                                </span>
                                <time class="fy-recent-time" datetime="{{ $reg->created_at->toIso8601String() }}">{{ $reg->created_at->diffForHumans(null, true) }}</time>
                            </a>
                        @endforeach
                    </div>
                @else
                    <div class="fy-empty">
                        <strong>Belum ada pendaftaran baru</strong>
                        Pendaftaran calon jamaah akan langsung muncul di sini.
                    </div>
                @endif
            </section>

            {{-- du: Jatuh Tempo Pembayaran --}}
            <section class="fy-card fy-du" aria-labelledby="fy-due-title">
                <div class="fy-card-head">
                    <div>
                        <h2 id="fy-due-title" class="fy-card-title">Jatuh Tempo Pembayaran</h2>
                        <p class="fy-card-sub">Jamaah dengan sisa tagihan yang mendekati batas pelunasan</p>
                    </div>
                    <a href="{{ route('admin.payments.index') }}" class="fy-chip-link">Lihat Tagihan</a>
                </div>

                @if($upcomingDueInvoices->isNotEmpty())
                    <div class="fy-due-list">
                        @foreach($upcomingDueInvoices as $inv)
                            @php
                                $dueDate = \Carbon\Carbon::parse($inv->due_date)->startOfDay();
                                $today = now()->startOfDay();
                                $daysLeft = (int) round(($dueDate->getTimestamp() - $today->getTimestamp()) / 86400);
                                $isOverdue = $daysLeft < 0;
                                $dueTag = $isOverdue
                                    ? 'Lewat ' . abs($daysLeft) . ' hari'
                                    : ($daysLeft === 0 ? 'Jatuh tempo hari ini' : 'Jatuh tempo dalam ' . $daysLeft . ' hari');
                                $dueTagClass = ($isOverdue || $daysLeft <= 2) ? 'is-danger' : '';
                            @endphp
                            <div class="fy-due-row">
                                <div class="fy-due-person">
                                    <strong>{{ $inv->registration->user->name ?? 'Jamaah' }}</strong>
                                    <span>{{ $inv->registration->package->name ?? '-' }}</span>
                                </div>
                                <span class="fy-due-tag {{ $dueTagClass }}">{{ $dueTag }}</span>
                                <span class="fy-due-amount">Rp {{ number_format($inv->remaining_balance, 0, ',', '.') }}</span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="fy-empty">
                        <strong>Semua pembayaran tertib</strong>
                        Tidak ada jamaah yang mendekati batas waktu pelunasan.
                    </div>
                @endif
            </section>

        </div>
    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/admin-dashboard.css') }}?v={{ @filemtime(public_path('css/admin-dashboard.css')) ?: '1' }}">
    @endpush

</x-layouts.admin>
