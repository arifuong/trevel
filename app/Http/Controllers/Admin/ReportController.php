<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Invoice;
use App\Models\DocumentType;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\RegistrationCancellation;
use App\Models\RegistrationMember;
use App\Models\User;
use App\Services\DocumentReadinessService;
use App\Services\DocumentRequirementService;
use App\Services\PeriodFilterService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function __construct(
        protected PeriodFilterService $periodFilterService,
        protected DocumentRequirementService $docRequirementService,
        protected DocumentReadinessService $readinessService
    ) {}

    /**
     * Halaman Utama Laporan Terpadu (7 Tab Laporan: Pendaftaran, Data Jamaah, Pembayaran, Dokumen, Kesiapan, Manifest, Rekapitulasi)
     */
    public function index(Request $request)
    {
        $tab = $this->resolveTab($request->input('tab', 'rekapitulasi'));
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $allPackages = Package::orderBy('departure_date', 'asc')->get();

        $viewData = [
            'tab' => $tab,
            'periodData' => $periodData,
            'allPackages' => $allPackages,
        ];

        // ══════════════════════════════════════════════════════════════════════
        // 1. LAPORAN PENDAFTARAN JAMAAH (Per Booking)
        // ══════════════════════════════════════════════════════════════════════
        if ($tab === 'pendaftaran') {
            $query = Registration::with(['user', 'package', 'packageVariant', 'members', 'invoice'])
                ->whereBetween('created_at', [$startDate, $endDate])
                ->latest('created_at');

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('user', function ($uq) use ($search) {
                        $uq->where('name', 'like', "%{$search}%")
                           ->orWhere('email', 'like', "%{$search}%")
                           ->orWhere('phone', 'like', "%{$search}%");
                    })->orWhereHas('package', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%");
                    })->orWhere('registration_number', 'like', "%{$search}%");
                });
            }

            if ($packageType = $request->input('package_type')) {
                $query->whereHas('package', fn($pq) => $pq->where('package_type', $packageType));
            }

            if ($packageId = $request->input('package_id')) {
                $query->where('package_id', $packageId);
            }

            if ($status = $request->input('status')) {
                $query->where('status', $status);
            }

            $baseQuery = Registration::whereBetween('created_at', [$startDate, $endDate]);
            $totalRegistrations = (clone $baseQuery)->count();
            $totalPax = DB::table('registration_members')
                ->join('registrations', 'registration_members.registration_id', '=', 'registrations.id')
                ->whereBetween('registrations.created_at', [$startDate, $endDate])
                ->count();

            $totalInvoiceValue = DB::table('invoices')
                ->join('registrations', 'invoices.registration_id', '=', 'registrations.id')
                ->whereBetween('registrations.created_at', [$startDate, $endDate])
                ->where('registrations.status', '!=', Registration::STATUS_DIBATALKAN)
                ->sum('invoices.total_price');

            $activePaxCount = DB::table('registration_members')
                ->join('registrations', 'registration_members.registration_id', '=', 'registrations.id')
                ->whereBetween('registrations.created_at', [$startDate, $endDate])
                ->whereIn('registrations.status', [
                    Registration::STATUS_JAMAAH,
                    Registration::STATUS_CICILAN_PELUNASAN,
                    Registration::STATUS_LUNAS,
                    Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
                    Registration::STATUS_BERANGKAT,
                    Registration::STATUS_SELESAI,
                ])
                ->count();

            $registrations = $query->paginate(15)->withQueryString();

            $exportParams = array_merge($periodData['queryParams'], [
                'tab' => 'pendaftaran',
                'search' => $request->input('search'),
                'package_type' => $request->input('package_type'),
                'package_id' => $request->input('package_id'),
                'status' => $request->input('status'),
            ]);

            $viewData['registrations'] = $registrations;
            $viewData['summary'] = [
                'totalRegistrations' => $totalRegistrations,
                'totalPax' => $totalPax,
                'totalInvoiceValue' => $totalInvoiceValue,
                'activePaxCount' => $activePaxCount,
            ];
            $viewData['exportCsvUrl'] = route('admin.reports.pendaftaran.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.pendaftaran.export', array_merge($exportParams, ['format' => 'pdf']));

        // ══════════════════════════════════════════════════════════════════════
        // 2. LAPORAN DATA JAMAAH (Per Individu Jamaah)
        // ══════════════════════════════════════════════════════════════════════
        } elseif ($tab === 'data-jamaah') {
            $allAgents = User::where('role', 'agen')->orderBy('name')->get();

            $query = RegistrationMember::with([
                'registration.user',
                'registration.package',
                'registration.packageVariant',
                'registration.creator',
            ])
            ->whereHas('registration', function ($q) use ($startDate, $endDate, $request) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
                if ($packageId = $request->input('package_id')) {
                    $q->where('package_id', $packageId);
                }
                if ($status = $request->input('status')) {
                    $q->where('status', $status);
                }
                if ($source = $request->input('source')) {
                    if ($source === 'daftar_sendiri' || $source === 'mandiri') {
                        $q->whereNull('created_by');
                    } elseif ($source === 'agen') {
                        $q->whereHas('creator', fn($cq) => $cq->where('role', 'agen'));
                    } elseif ($source === 'admin') {
                        $q->whereHas('creator', fn($cq) => $cq->whereIn('role', ['admin', 'super_admin']));
                    }
                }
                if ($agentId = $request->input('agent_id')) {
                    // Atribusi utama: registrations.agent_id. Fallback untuk data lama
                    // yang belum punya agent_id tetapi dicatat oleh user agen.
                    $q->where(function ($aq) use ($agentId) {
                        $aq->where('agent_id', $agentId)
                           ->orWhere(function ($legacy) use ($agentId) {
                               $legacy->whereNull('agent_id')->where('created_by', $agentId);
                           });
                    });
                }
            })
            ->latest('id');

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('nik', 'like', "%{$search}%")
                      ->orWhere('no_passport', 'like', "%{$search}%")
                      ->orWhere('birth_place', 'like', "%{$search}%")
                      ->orWhere('address', 'like', "%{$search}%")
                      ->orWhereHas('registration', function ($rq) use ($search) {
                          $rq->where('registration_number', 'like', "%{$search}%")
                             ->orWhereHas('user', fn($uq) => $uq->where('phone', 'like', "%{$search}%"));
                      });
                });
            }

            if ($gender = $request->input('gender')) {
                $query->where('gender', $gender);
            }

            $allMembersQuery = RegistrationMember::whereHas('registration', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            });

            $totalMembers = (clone $allMembersQuery)->count();
            $totalMale = (clone $allMembersQuery)->where('gender', 'laki-laki')->count();
            $totalFemale = (clone $allMembersQuery)->where('gender', 'perempuan')->count();
            $totalBookings = (clone $allMembersQuery)->distinct('registration_id')->count('registration_id');

            $totalSelfRegistered = (clone $allMembersQuery)->whereHas('registration', fn($rq) => $rq->whereNull('created_by'))->count();
            $totalAgentRegistered = (clone $allMembersQuery)->whereHas('registration', fn($rq) => $rq->whereHas('creator', fn($cq) => $cq->where('role', 'agen')))->count();

            $members = $query->paginate(15)->withQueryString();

            $exportParams = array_merge($periodData['queryParams'], [
                'tab' => 'data-jamaah',
                'search' => $request->input('search'),
                'package_id' => $request->input('package_id'),
                'gender' => $request->input('gender'),
                'status' => $request->input('status'),
                'source' => $request->input('source'),
                'agent_id' => $request->input('agent_id'),
            ]);

            $viewData['allAgents'] = $allAgents;
            $viewData['members'] = $members;
            $viewData['summary'] = [
                'totalMembers' => $totalMembers,
                'totalMale' => $totalMale,
                'totalFemale' => $totalFemale,
                'totalBookings' => $totalBookings,
                'totalSelfRegistered' => $totalSelfRegistered,
                'totalAgentRegistered' => $totalAgentRegistered,
            ];
            $viewData['exportCsvUrl'] = route('admin.reports.data-jamaah.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.data-jamaah.export', array_merge($exportParams, ['format' => 'pdf']));

        // ══════════════════════════════════════════════════════════════════════
        // 2b. LAPORAN PENDAFTARAN & JAMAAH (Satu Tabel per Jamaah)
        // ══════════════════════════════════════════════════════════════════════
        } elseif ($tab === 'pendaftaran-jamaah') {
            $allAgents = User::where('role', 'agen')->orderBy('name')->get();
            $statusGroups = $this->registrationStatusGroups();
            $statusGroupByCode = $this->registrationStatusGroupByCode();

            $query = RegistrationMember::with([
                'registration.user',
                'registration.package',
                'registration.packageVariant',
                'registration.agent',
                'registration.creator',
            ])
            ->whereHas('registration', function ($q) use ($startDate, $endDate, $request, $statusGroups) {
                $q->whereBetween('created_at', [$startDate, $endDate]);

                if ($packageId = $request->input('package_id')) {
                    $q->where('package_id', $packageId);
                }

                if (($statusGroup = $request->input('status_group')) && isset($statusGroups[$statusGroup])) {
                    $q->whereIn('status', $statusGroups[$statusGroup]);
                }

                if ($agentId = $request->input('agent_id')) {
                    // Atribusi utama: registrations.agent_id. Fallback untuk data lama
                    // yang belum punya agent_id tetapi dicatat oleh user agen.
                    $q->where(function ($aq) use ($agentId) {
                        $aq->where('agent_id', $agentId)
                           ->orWhere(function ($legacy) use ($agentId) {
                               $legacy->whereNull('agent_id')->where('created_by', $agentId);
                           });
                    });
                }
            })
            ->latest('id');

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('no_passport', 'like', "%{$search}%")
                      ->orWhereHas('registration.agent', fn($aq) => $aq->where('name', 'like', "%{$search}%"))
                      ->orWhereHas('registration', function ($rq) use ($search) {
                          $rq->whereHas('creator', function ($cq) use ($search) {
                              $cq->where('role', 'agen')->where('name', 'like', "%{$search}%");
                          });
                      });
                });
            }

            $baseMembersQuery = RegistrationMember::whereHas('registration', function ($q) use ($startDate, $endDate) {
                $q->whereBetween('created_at', [$startDate, $endDate]);
            });

            $summary = [
                'totalMembers' => (clone $baseMembersQuery)->count(),
            ];
            foreach ($statusGroups as $key => $codes) {
                $summary[$key] = (clone $baseMembersQuery)
                    ->whereHas('registration', fn($rq) => $rq->whereIn('status', $codes))
                    ->count();
            }

            $members = $query->paginate(15)->withQueryString();

            $exportParams = array_merge($periodData['queryParams'], [
                'tab' => 'pendaftaran-jamaah',
                'search' => $request->input('search'),
                'package_id' => $request->input('package_id'),
                'status_group' => $request->input('status_group'),
                'agent_id' => $request->input('agent_id'),
            ]);

            $viewData['allAgents'] = $allAgents;
            $viewData['members'] = $members;
            $viewData['summary'] = $summary;
            $viewData['statusGroups'] = $statusGroups;
            $viewData['statusGroupByCode'] = $statusGroupByCode;
            $viewData['exportCsvUrl'] = route('admin.reports.pendaftaran-jamaah.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.pendaftaran-jamaah.export', array_merge($exportParams, ['format' => 'pdf']));

        // ══════════════════════════════════════════════════════════════════════
        // 3. LAPORAN PEMBAYARAN & PIUTANG
        // ══════════════════════════════════════════════════════════════════════
        } elseif ($tab === 'pembayaran') {
            $query = Registration::with(['user', 'package', 'packageVariant', 'invoice', 'payments', 'agent', 'creator'])
                ->whereBetween('created_at', [$startDate, $endDate])
                ->where('status', '!=', Registration::STATUS_DIBATALKAN)
                ->latest('created_at');

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('registration_number', 'like', "%{$search}%")
                      ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                      ->orWhereHas('package', fn($pq) => $pq->where('name', 'like', "%{$search}%"));
                });
            }

            if ($packageId = $request->input('package_id')) {
                $query->where('package_id', $packageId);
            }

            if ($agentId = $request->input('agent_id')) {
                $query->where(function ($aq) use ($agentId) {
                    $aq->where('agent_id', $agentId)
                       ->orWhere(function ($legacy) use ($agentId) {
                           $legacy->whereNull('agent_id')->where('created_by', $agentId);
                       });
                });
            }

            if ($paymentStatus = $request->input('payment_status')) {
                if ($paymentStatus === 'lunas') {
                    $query->whereHas('invoice', fn($iq) => $iq->where('remaining_balance', '<=', 0));
                } elseif ($paymentStatus === 'belum_lunas') {
                    $query->whereHas('invoice', fn($iq) => $iq->where('remaining_balance', '>', 0));
                }
            }

            // Ringkasan dihitung lewat agregasi SQL, tanpa memuat seluruh model
            // beserta relasinya ke memori.
            $totalTransactions = (clone $query)->count();

            $matchingIds = (clone $query)->toBase()->select('registrations.id');
            $invoiceTotals = DB::table('invoices')
                ->whereIn('registration_id', $matchingIds)
                ->selectRaw('coalesce(sum(total_price), 0) as total_contract')
                ->selectRaw('coalesce(sum(total_paid), 0) as total_paid')
                ->selectRaw('coalesce(sum(remaining_balance), 0) as total_outstanding')
                ->first();

            $totalContract = (float) ($invoiceTotals->total_contract ?? 0);
            $totalPaid = (float) ($invoiceTotals->total_paid ?? 0);
            $totalOutstanding = (float) ($invoiceTotals->total_outstanding ?? 0);

            $registrations = $query->paginate(15)->withQueryString();

            $exportParams = array_merge($periodData['queryParams'], [
                'tab' => 'pembayaran',
                'search' => $request->input('search'),
                'package_id' => $request->input('package_id'),
                'payment_status' => $request->input('payment_status'),
                'agent_id' => $request->input('agent_id'),
            ]);

            $viewData['allAgents'] = User::where('role', 'agen')->orderBy('name')->get();
            $viewData['registrations'] = $registrations;
            $viewData['summary'] = [
                'totalTransactions' => $totalTransactions,
                'totalContract' => $totalContract,
                'totalPaid' => $totalPaid,
                'totalOutstanding' => $totalOutstanding,
            ];
            $viewData['exportCsvUrl'] = route('admin.reports.pembayaran.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.pembayaran.export', array_merge($exportParams, ['format' => 'pdf']));

        // ══════════════════════════════════════════════════════════════════════
        // 4. LAPORAN BERKAS & KESIAPAN KEBERANGKATAN
        // ══════════════════════════════════════════════════════════════════════
        } elseif ($tab === 'berkas-kesiapan') {
            $allAgents = User::where('role', 'agen')->orderBy('name')->get();

            $query = RegistrationMember::with([
                'registration.package',
                'registration.packageVariant',
                'registration.invoice',
                'registration.payments',
                'registration.user',
                'registration.agent',
                'registration.creator',
                'registration.members.documents.documentType',
                'documents.documentType',
            ])
            ->whereHas('registration', function ($q) use ($startDate, $endDate, $request) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', '!=', Registration::STATUS_DIBATALKAN);

                if ($packageId = $request->input('package_id')) {
                    $q->where('package_id', $packageId);
                }

                if ($agentId = $request->input('agent_id')) {
                    // Atribusi utama: registrations.agent_id. Fallback data lama
                    // yang belum punya agent_id tetapi dicatat oleh user agen.
                    $q->where(function ($aq) use ($agentId) {
                        $aq->where('agent_id', $agentId)
                           ->orWhere(function ($legacy) use ($agentId) {
                               $legacy->whereNull('agent_id')->where('created_by', $agentId);
                           });
                    });
                }
            })
            ->latest('id');

            if ($search = $request->input('search')) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('no_passport', 'like', "%{$search}%")
                      ->orWhereHas('registration', fn($rq) => $rq->where('registration_number', 'like', "%{$search}%"));
                });
            }

            $allMembers = (clone $query)->get();
            $registrationReadiness = $this->buildRegistrationReadinessMap($allMembers);
            $allMembers = $allMembers->map(
                fn ($member) => $this->decorateMemberReadiness($member, $registrationReadiness)
            );

            // Filter status kesiapan (berbasis pendaftaran): siap / belum_siap / selesai.
            $readinessFilter = $request->input('readiness_status');
            if ($readinessFilter && in_array($readinessFilter, ['siap', 'belum_siap', 'selesai'])) {
                $allMembers = $allMembers->filter(
                    fn ($m) => ($m->registration_readiness['display_status'] ?? 'belum_siap') === $readinessFilter
                )->values();
            }

            $totalMembers = $allMembers->count();
            $totalReadyMembers = $allMembers->where('readiness.is_ready', true)->count();

            $filteredRegistrations = $allMembers->pluck('registration')->filter()->unique('id');
            $filteredRegReadiness = collect($registrationReadiness)
                ->only($filteredRegistrations->pluck('id')->all());

            $totalRegistrations = $filteredRegReadiness->count();
            $totalRegistrationsReady = $filteredRegReadiness
                ->where('is_ready', true)
                ->where('is_completed', false)
                ->count();
            $totalRegistrationsCompleted = $filteredRegReadiness->where('is_completed', true)->count();
            $totalRegistrationsNotReady = max(
                0,
                $totalRegistrations - $totalRegistrationsReady - $totalRegistrationsCompleted
            );

            // Tanggal keberangkatan terdekat
            $earliestDeparture = Package::where('departure_date', '>=', now())
                ->orderBy('departure_date', 'asc')
                ->value('departure_date');

            $page = LengthAwarePaginator::resolveCurrentPage();
            $perPage = 15;
            $pagedData = $allMembers->slice(($page - 1) * $perPage, $perPage)->values();
            $members = new LengthAwarePaginator($pagedData, $allMembers->count(), $perPage, $page, [
                'path' => LengthAwarePaginator::resolveCurrentPath(),
                'query' => $request->query(),
            ]);

            $exportParams = array_merge($periodData['queryParams'], [
                'tab' => 'berkas-kesiapan',
                'search' => $request->input('search'),
                'package_id' => $request->input('package_id'),
                'readiness_status' => $readinessFilter,
                'agent_id' => $request->input('agent_id'),
            ]);

            $viewData['allAgents'] = $allAgents;
            $viewData['members'] = $members;
            $viewData['summary'] = [
                'totalMembers' => $totalMembers,
                'totalReadyMembers' => $totalReadyMembers,
                'totalRegistrations' => $totalRegistrations,
                'totalRegistrationsReady' => $totalRegistrationsReady,
                'totalRegistrationsCompleted' => $totalRegistrationsCompleted,
                'totalRegistrationsNotReady' => $totalRegistrationsNotReady,
                'earliestDeparture' => $earliestDeparture ? Carbon::parse($earliestDeparture)->translatedFormat('d M Y') : '-',
            ];
            $viewData['exportCsvUrl'] = route('admin.reports.berkas-kesiapan.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.berkas-kesiapan.export', array_merge($exportParams, ['format' => 'pdf']));

        // ══════════════════════════════════════════════════════════════════════
        // 6. MANIFEST KEBERANGKATAN JAMAAH
        // ══════════════════════════════════════════════════════════════════════
        } elseif ($tab === 'manifest') {
            $selectedPackageId = $request->input('package_id');
            if (!$selectedPackageId && $allPackages->isNotEmpty()) {
                $selectedPackageId = $allPackages->first()->id;
            }

            $selectedPackage = Package::with(['variants.hotelMakkah', 'variants.hotelMadinah', 'variants.airlines'])
                ->find($selectedPackageId);

            $members = collect();
            if ($selectedPackage) {
                $mQuery = RegistrationMember::with([
                        'registration.user',
                        'registration.package',
                        'registration.packageVariant',
                        'registration.agent',
                        'registration.creator',
                        'documents.documentType',
                    ])
                    ->whereHas('registration', function ($q) use ($selectedPackageId, $startDate, $endDate) {
                        $q->where('package_id', $selectedPackageId)
                          ->whereBetween('created_at', [$startDate, $endDate])
                          ->where('status', '!=', Registration::STATUS_DIBATALKAN)
                          ->where(function ($cq) {
                              $cq->whereNull('cancellation_status')
                                 ->orWhere('cancellation_status', '!=', RegistrationCancellation::STATUS_APPROVED);
                          });
                    });

                if ($search = $request->input('search')) {
                    $mQuery->where(function ($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('no_passport', 'like', "%{$search}%");
                    });
                }

                $members = $mQuery->orderBy('registration_id')->get();
            }

            $totalPax = $members->count();
            $totalMale = $members->where('gender', 'laki-laki')->count();
            $totalFemale = $members->where('gender', 'perempuan')->count();

            $exportParams = array_merge($periodData['queryParams'], [
                'tab' => 'manifest',
                'package_id' => $selectedPackageId,
                'search' => $request->input('search'),
            ]);

            $viewData['selectedPackage'] = $selectedPackage;
            $viewData['members'] = $members;
            $viewData['summary'] = [
                'totalPax' => $totalPax,
                'totalMale' => $totalMale,
                'totalFemale' => $totalFemale,
            ];
            $viewData['agentInfoFor'] = fn($m) => $this->resolveAgentInfo($m->registration);
            $viewData['visaInfoFor'] = fn($m) => $this->resolveVisaInfo($m);
            $viewData['categoryExportUrls'] = [];
            foreach (['maskapai', 'hotel', 'visa'] as $category) {
                $viewData['categoryExportUrls'][$category] = [
                    'csv' => route('admin.reports.manifest.category.export', array_merge($exportParams, [
                        'category' => $category,
                        'format' => 'csv',
                    ])),
                    'pdf' => route('admin.reports.manifest.category.export', array_merge($exportParams, [
                        'category' => $category,
                        'format' => 'pdf',
                    ])),
                ];
            }
            $viewData['exportCsvUrl'] = route('admin.reports.manifest.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.manifest.export', array_merge($exportParams, ['format' => 'pdf']));

        // ══════════════════════════════════════════════════════════════════════
        // 7. LAPORAN REKAPITULASI EKSEKUTIF
        // ══════════════════════════════════════════════════════════════════════
        } elseif ($tab === 'rekapitulasi') {
            // Hanya ambil kolom yang dibutuhkan + hitung anggota lewat subquery
            // agregat (withCount), bukan memuat semua baris anggota ke memori.
            $baseRegs = Registration::query()
                ->whereBetween('created_at', [$startDate, $endDate])
                ->withCount('members')
                ->with(['invoice:id,registration_id,total_price,total_paid,remaining_balance'])
                ->get(['id', 'package_id', 'status', 'agent_id']);

            $activeRegs = $baseRegs->where('status', '!=', Registration::STATUS_DIBATALKAN);
            $confirmedStatuses = $this->confirmedStatuses();

            $totalRegistrations = $baseRegs->count();
            $totalPax = $baseRegs->sum('members_count');
            $totalContract = $activeRegs->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
            $totalPaid = $activeRegs->sum(fn($r) => (float)($r->invoice->total_paid ?? 0));
            $totalOutstanding = $activeRegs->sum(fn($r) => (float)($r->invoice->remaining_balance ?? 0));

            // Ringkasan tambahan untuk kartu eksekutif.
            $totalConfirmedPax = $baseRegs->whereIn('status', $confirmedStatuses)->sum('members_count');
            $totalReadyPax = $baseRegs->where('status', Registration::STATUS_BERANGKAT)->sum('members_count');

            // Grafik tren pendaftaran & pemasukan mengikuti periode aktif.
            $period = $periodData['period'];
            $buckets = $this->periodFilterService->getBuckets($startDate, $endDate, $period);

            $registrationsInPeriod = Registration::whereBetween('created_at', [$startDate, $endDate])
                ->where('status', '!=', Registration::STATUS_DIBATALKAN)
                ->where(function ($cq) {
                    $cq->whereNull('cancellation_status')
                       ->orWhere('cancellation_status', '!=', RegistrationCancellation::STATUS_APPROVED);
                })
                ->select('id', 'created_at')
                ->get();

            $paymentsInPeriod = Payment::where('status', Payment::STATUS_DISETUJUI)
                ->whereBetween('verified_at', [$startDate, $endDate])
                ->select('id', 'amount', 'verified_at')
                ->get();

            $chartLabels = [];
            $registrationChartData = [];
            $paymentChartData = [];
            $bucketRegistrations = [];
            $bucketPayments = [];

            foreach ($buckets as $bucket) {
                $chartLabels[] = $bucket['label'];
                $bStart = $bucket['start'];
                $bEnd = $bucket['end'];

                $regCount = $registrationsInPeriod->filter(
                    fn($reg) => $reg->created_at >= $bStart && $reg->created_at <= $bEnd
                )->count();

                $paySum = (float) $paymentsInPeriod->filter(
                    fn($pay) => $pay->verified_at >= $bStart && $pay->verified_at <= $bEnd
                )->sum('amount');

                $bucketRegistrations[] = $regCount;
                $bucketPayments[] = $paySum;
                $registrationChartData[] = $regCount;
                $paymentChartData[] = $paySum;
            }

            // Breakdown Berdasarkan Paket
            $packageBreakdown = $allPackages->map(function ($pkg) use ($baseRegs) {
                $pkgRegs = $baseRegs->where('package_id', $pkg->id);
                $activePkgRegs = $pkgRegs->where('status', '!=', Registration::STATUS_DIBATALKAN);

                $pax = $pkgRegs->sum('members_count');
                $contract = $activePkgRegs->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
                $paid = $activePkgRegs->sum(fn($r) => (float)($r->invoice->total_paid ?? 0));
                $outstanding = $activePkgRegs->sum(fn($r) => (float)($r->invoice->remaining_balance ?? 0));
                $fillPct = $pkg->quota > 0 ? min(100, round(($pax / $pkg->quota) * 100)) : 0;

                return [
                    'package' => $pkg,
                    'booking_count' => $pkgRegs->count(),
                    'pax_count' => $pax,
                    'contract_value' => $contract,
                    'paid_value' => $paid,
                    'outstanding_value' => $outstanding,
                    'fill_percentage' => $fillPct,
                    'remaining_quota' => max(0, (int) $pkg->quota - (int) $pax),
                ];
            })->filter(fn($item) => $item['booking_count'] > 0 || $item['package']->quota > 0)->values();

            // Breakdown Berdasarkan Status Pendaftaran
            $allStatuses = [
                Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN => 'Menunggu Verifikasi Dokumen',
                Registration::STATUS_MENUNGGU_PEMBAYARAN_DP => 'Menunggu Pembayaran DP',
                Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP => 'Menunggu Verifikasi DP',
                Registration::STATUS_JAMAAH => 'Sudah Terdaftar Resmi',
                Registration::STATUS_CICILAN_PELUNASAN => 'Proses Pelunasan',
                Registration::STATUS_LUNAS => 'Lunas',
                Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN => 'Dokumen Keberangkatan',
                Registration::STATUS_BERANGKAT => 'Siap Berangkat',
                Registration::STATUS_SELESAI => 'Selesai',
                Registration::STATUS_DIBATALKAN => 'Dibatalkan',
            ];

            $statusBreakdown = collect($allStatuses)->map(function ($label, $statusCode) use ($baseRegs, $totalRegistrations) {
                $statusRegs = $baseRegs->where('status', $statusCode);
                $bCount = $statusRegs->count();
                $paxCount = $statusRegs->sum('members_count');
                $contractValue = $statusRegs->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
                $percentage = $totalRegistrations > 0 ? round(($bCount / $totalRegistrations) * 100, 1) : 0;

                return [
                    'code' => $statusCode,
                    'label' => $label,
                    'booking_count' => $bCount,
                    'pax_count' => $paxCount,
                    'contract_value' => $contractValue,
                    'percentage' => $percentage,
                ];
            })->values();

            $exportParams = array_merge($periodData['queryParams'], ['tab' => 'rekapitulasi']);

            // Rekap per agen: atribusi memakai registrations.agent_id.
            $agentRecap = $this->buildAgentRecap($baseRegs);

            $viewData['summary'] = [
                'totalRegistrations' => $totalRegistrations,
                'totalPax' => $totalPax,
                'totalContract' => $totalContract,
                'totalPaid' => $totalPaid,
                'totalOutstanding' => $totalOutstanding,
                'totalConfirmedPax' => $totalConfirmedPax,
                'totalReadyPax' => $totalReadyPax,
            ];
            $viewData['packageBreakdown'] = $packageBreakdown;
            $viewData['statusBreakdown'] = $statusBreakdown;
            $viewData['chartLabels'] = $chartLabels;
            $viewData['registrationChartData'] = $registrationChartData;
            $viewData['paymentChartData'] = $paymentChartData;
            $viewData['agentRecap'] = $agentRecap;
            $viewData['filterParams'] = $periodData['queryParams'];
            $viewData['exportCsvUrl'] = route('admin.reports.rekapitulasi.export', array_merge($exportParams, ['format' => 'csv']));
            $viewData['exportPdfUrl'] = route('admin.reports.rekapitulasi.export', array_merge($exportParams, ['format' => 'pdf']));
        }

        if ($request->ajax()) {
            return view('admin.reports.partials.' . str_replace('-', '_', $tab), $viewData);
        }

        return view('admin.reports.index', $viewData);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 1: Pendaftaran Jamaah (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportPendaftaran(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $query = Registration::with(['user', 'package', 'packageVariant', 'members', 'invoice'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->latest('created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                  ->orWhereHas('package', fn($pq) => $pq->where('name', 'like', "%{$search}%"))
                  ->orWhere('registration_number', 'like', "%{$search}%");
            });
        }

        if ($packageType = $request->input('package_type')) {
            $query->whereHas('package', fn($pq) => $pq->where('package_type', $packageType));
        }

        if ($packageId = $request->input('package_id')) {
            $query->where('package_id', $packageId);
        }

        if ($status = $request->input('status')) {
            $query->where('status', $status);
        }

        $items = $query->get();
        $filename = 'Laporan_Pendaftaran_Jamaah_' . $periodData['startDate']->format('Ymd') . '_' . $periodData['endDate']->format('Ymd');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf_pendaftaran', [
                'items' => $items,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'No. Pendaftaran', 'Tanggal Daftar', 'Nama Pemesan',
                'Email', 'No. HP', 'Paket Ibadah', 'Varian', 'Kamar',
                'PAX', 'Status', 'Total Biaya (Rp)'
            ]);

            foreach ($items as $idx => $reg) {
                fputcsv($handle, [
                    $idx + 1,
                    $reg->registration_number,
                    $reg->created_at->format('d/m/Y H:i'),
                    $reg->jamaah_name_for_documents,
                    $reg->contact_email ?? $reg->user?->email ?? '-',
                    $reg->contact_phone ?? $reg->user?->phone ?? '-',
                    $reg->package->name ?? '-',
                    $reg->packageVariant->name ?? 'Standar',
                    ucfirst($reg->room_type ?? 'Quad'),
                    $reg->members->count(),
                    $reg->status_label,
                    $reg->invoice->total_price ?? 0,
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 2: Data Jamaah (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportDataJamaah(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $query = RegistrationMember::with([
            'registration.user',
            'registration.package',
            'registration.packageVariant',
            'registration.creator',
        ])
        ->whereHas('registration', function ($q) use ($startDate, $endDate, $request) {
            $q->whereBetween('created_at', [$startDate, $endDate]);
            if ($packageId = $request->input('package_id')) {
                $q->where('package_id', $packageId);
            }
            if ($status = $request->input('status')) {
                $q->where('status', $status);
            }
            if ($source = $request->input('source')) {
                if ($source === 'daftar_sendiri' || $source === 'mandiri') {
                    $q->whereNull('created_by');
                } elseif ($source === 'agen') {
                    $q->whereHas('creator', fn($cq) => $cq->where('role', 'agen'));
                } elseif ($source === 'admin') {
                    $q->whereHas('creator', fn($cq) => $cq->whereIn('role', ['admin', 'super_admin']));
                }
            }
            if ($agentId = $request->input('agent_id')) {
                $q->where('created_by', $agentId);
            }
        })
        ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_passport', 'like', "%{$search}%")
                  ->orWhere('birth_place', 'like', "%{$search}%")
                  ->orWhere('address', 'like', "%{$search}%")
                  ->orWhereHas('registration', function ($rq) use ($search) {
                      $rq->where('registration_number', 'like', "%{$search}%")
                         ->orWhereHas('user', fn($uq) => $uq->where('phone', 'like', "%{$search}%"));
                  });
            });
        }

        if ($gender = $request->input('gender')) {
            $query->where('gender', $gender);
        }

        $items = $query->get();
        $filename = 'Laporan_Data_Jamaah_' . $periodData['startDate']->format('Ymd') . '_' . $periodData['endDate']->format('Ymd');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf_data_jamaah', [
                'items' => $items,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.',
                'No. Registrasi',
                'Tanggal Registrasi',
                'Nama Jamaah',
                'NIK',
                'No. Paspor',
                'Jenis Kelamin',
                'Tempat Lahir',
                'Tanggal Lahir',
                'No. HP',
                'Alamat',
                'Paket Ibadah',
                'Varian Paket',
                'Tipe Kamar',
                'Sumber Pendaftaran',
                'Nama Agen',
                'Status Jamaah',
            ]);

            foreach ($items as $idx => $m) {
                fputcsv($handle, [
                    $idx + 1,
                    $m->registration->registration_number ?? '-',
                    $m->registration->created_at ? $m->registration->created_at->format('d/m/Y') : '-',
                    $m->name,
                    $m->nik ? '="' . $m->nik . '"' : '-',
                    $m->no_passport ?? '-',
                    $m->gender_label,
                    $m->birth_place ?? '-',
                    $m->birth_date ? $m->birth_date->format('d/m/Y') : '-',
                    $m->registration->user->phone ? '="' . $m->registration->user->phone . '"' : '-',
                    $m->address ?: ($m->registration->user->address ?? '-'),
                    $m->registration->package->name ?? '-',
                    $m->registration->packageVariant->name ?? 'Standar',
                    ucfirst($m->registration->room_type ?? 'Quad'),
                    $m->registration->registration_source,
                    $m->registration->agent_name,
                    $m->registration->status_label ?? '-',
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 2b: Pendaftaran & Jamaah (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportPendaftaranJamaah(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $statusGroups = $this->registrationStatusGroups();
        $statusGroupByCode = $this->registrationStatusGroupByCode();
        $statusGroupLabels = [
            'calon' => 'Calon',
            'terkonfirmasi' => 'Terkonfirmasi',
            'batal' => 'Batal',
            'sudah_berangkat' => 'Sudah Berangkat',
        ];

        $query = RegistrationMember::with([
            'registration.user',
            'registration.package',
            'registration.packageVariant',
            'registration.agent',
            'registration.creator',
        ])
        ->whereHas('registration', function ($q) use ($startDate, $endDate, $request, $statusGroups) {
            $q->whereBetween('created_at', [$startDate, $endDate]);

            if ($packageId = $request->input('package_id')) {
                $q->where('package_id', $packageId);
            }

            if (($statusGroup = $request->input('status_group')) && isset($statusGroups[$statusGroup])) {
                $q->whereIn('status', $statusGroups[$statusGroup]);
            }

            if ($agentId = $request->input('agent_id')) {
                $q->where(function ($aq) use ($agentId) {
                    $aq->where('agent_id', $agentId)
                       ->orWhere(function ($legacy) use ($agentId) {
                           $legacy->whereNull('agent_id')->where('created_by', $agentId);
                       });
                });
            }
        })
        ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('no_passport', 'like', "%{$search}%")
                  ->orWhereHas('registration.agent', fn($aq) => $aq->where('name', 'like', "%{$search}%"))
                  ->orWhereHas('registration', function ($rq) use ($search) {
                      $rq->whereHas('creator', function ($cq) use ($search) {
                          $cq->where('role', 'agen')->where('name', 'like', "%{$search}%");
                      });
                  });
            });
        }

        $items = $query->get();
        $filename = 'Laporan_Pendaftaran_Jamaah_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd');

        $agentInfoFor = function ($m) {
            $reg = $m->registration;
            $agent = null;

            if ($reg) {
                if ($reg->agent) {
                    $agent = $reg->agent;
                } elseif ($reg->creator && $reg->creator->role === 'agen') {
                    $agent = $reg->creator;
                }
            }

            if (!$agent) {
                return ['name' => 'Langsung / Tanpa Agen', 'code' => null];
            }

            return ['name' => $agent->name, 'code' => $agent->agent_code ?? null];
        };

        // Label agen untuk CSV: nama agen, dengan kode agen sebagai info tambahan.
        $agentLabelFor = function ($m) use ($agentInfoFor) {
            $info = $agentInfoFor($m);

            return $info['code'] ? $info['name'] . ' (' . $info['code'] . ')' : $info['name'];
        };

        // Nomor paspor sebagai teks eksplisit agar Excel tidak mengubah format
        // (nol di depan hilang / berubah menjadi notasi ilmiah).
        $excelText = function ($value) {
            $value = trim((string) $value);
            if ($value === '') {
                return '-';
            }

            return '="' . str_replace('"', '""', $value) . '"';
        };

        $statusLabelFor = function ($m) use ($statusGroupByCode, $statusGroupLabels) {
            $status = $m->registration->status ?? null;
            $group = $statusGroupByCode[$status] ?? null;

            return $group ? $statusGroupLabels[$group] : ($m->registration->status_label ?? '-');
        };

        if ($format === 'pdf') {
            // DomPDF membangun frame untuk setiap sel; beri ruang memori agar
            // ekspor periode panjang (mis. satu tahun) tidak kehabisan memori.
            @ini_set('memory_limit', '512M');

            $pdf = Pdf::loadView('admin.reports.pdf_pendaftaran_jamaah', [
                'items' => $items,
                'agentInfoFor' => $agentInfoFor,
                'statusLabelFor' => $statusLabelFor,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($items, $agentLabelFor, $excelText, $statusLabelFor) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'No. Registrasi', 'Tanggal Daftar', 'Nama Jamaah', 'No. Paspor',
                'Kontak', 'Paket Ibadah', 'Varian Paket', 'Tipe Kamar', 'Status', 'Agen',
            ]);

            foreach ($items as $idx => $m) {
                fputcsv($handle, [
                    $idx + 1,
                    $m->registration->registration_number ?? '-',
                    $m->registration->created_at ? $m->registration->created_at->format('d/m/Y') : '-',
                    $m->name,
                    $excelText($m->no_passport),
                    $m->registration->user->phone ?? '-',
                    $m->registration->package->name ?? '-',
                    $m->registration->packageVariant->name ?? 'Standar',
                    ucfirst($m->registration->room_type ?? 'Quad'),
                    $statusLabelFor($m),
                    $agentLabelFor($m),
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 3: Pembayaran & Piutang (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportPembayaran(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $query = Registration::with(['user', 'package', 'packageVariant', 'invoice', 'payments', 'agent', 'creator'])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->where('status', '!=', Registration::STATUS_DIBATALKAN)
            ->latest('created_at');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('registration_number', 'like', "%{$search}%")
                  ->orWhereHas('user', fn($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('phone', 'like', "%{$search}%"))
                  ->orWhereHas('package', fn($pq) => $pq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($packageId = $request->input('package_id')) {
            $query->where('package_id', $packageId);
        }

        if ($agentId = $request->input('agent_id')) {
            $query->where(function ($aq) use ($agentId) {
                $aq->where('agent_id', $agentId)
                   ->orWhere(function ($legacy) use ($agentId) {
                       $legacy->whereNull('agent_id')->where('created_by', $agentId);
                   });
            });
        }

        if ($paymentStatus = $request->input('payment_status')) {
            if ($paymentStatus === 'lunas') {
                $query->whereHas('invoice', fn($iq) => $iq->where('remaining_balance', '<=', 0));
            } elseif ($paymentStatus === 'belum_lunas') {
                $query->whereHas('invoice', fn($iq) => $iq->where('remaining_balance', '>', 0));
            }
        }

        $items = $query->get();
        $filename = 'Laporan_Pembayaran_' . $periodData['startDate']->format('Ymd') . '_' . $periodData['endDate']->format('Ymd');

        $agentInfoFor = function ($r) {
            $agent = $r->agent;
            if (!$agent && $r->creator && $r->creator->role === 'agen') {
                $agent = $r->creator;
            }

            if (!$agent) {
                return ['name' => 'Langsung / Tanpa Agen', 'code' => null];
            }

            return ['name' => $agent->name, 'code' => $agent->agent_code ?? null];
        };

        $agentLabelFor = function ($r) use ($agentInfoFor) {
            $info = $agentInfoFor($r);

            return $info['code'] ? $info['name'] . ' (' . $info['code'] . ')' : $info['name'];
        };

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf_pembayaran', [
                'items' => $items,
                'agentInfoFor' => $agentInfoFor,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($items, $agentLabelFor) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'No. Registrasi', 'Nama Pemesan', 'No. HP', 'Paket Ibadah',
                'Agen', 'Total Biaya (Rp)', 'Total Dibayar (Rp)', 'Sisa Pembayaran (Rp)', 'Status Pembayaran'
            ]);

            foreach ($items as $idx => $r) {
                $inv = $r->invoice;
                $isPaid = ($inv && (float)$inv->remaining_balance <= 0);
                fputcsv($handle, [
                    $idx + 1,
                    $r->registration_number,
                    $r->jamaah_name_for_documents,
                    $r->contact_phone ?? $r->user?->phone ?? '-',
                    $r->package->name ?? '-',
                    $agentLabelFor($r),
                    $inv->total_price ?? 0,
                    $inv->total_paid ?? 0,
                    $inv->remaining_balance ?? 0,
                    $isPaid ? 'LUNAS' : 'BELUM LUNAS',
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 4: Berkas & Kesiapan (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportBerkasKesiapan(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $query = RegistrationMember::with([
            'registration.package',
            'registration.packageVariant',
            'registration.invoice',
            'registration.payments',
            'registration.user',
            'registration.agent',
            'registration.creator',
            'registration.members.documents.documentType',
            'documents.documentType',
        ])
        ->whereHas('registration', function ($q) use ($startDate, $endDate, $request) {
            $q->whereBetween('created_at', [$startDate, $endDate])
              ->where('status', '!=', Registration::STATUS_DIBATALKAN);

            if ($packageId = $request->input('package_id')) {
                $q->where('package_id', $packageId);
            }

            if ($agentId = $request->input('agent_id')) {
                $q->where(function ($aq) use ($agentId) {
                    $aq->where('agent_id', $agentId)
                       ->orWhere(function ($legacy) use ($agentId) {
                           $legacy->whereNull('agent_id')->where('created_by', $agentId);
                       });
                });
            }
        })
        ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('no_passport', 'like', "%{$search}%")
                  ->orWhereHas('registration', fn($rq) => $rq->where('registration_number', 'like', "%{$search}%"));
            });
        }

        $items = $query->get();
        $registrationReadiness = $this->buildRegistrationReadinessMap($items);
        $items = $items->map(
            fn ($m) => $this->decorateMemberReadiness($m, $registrationReadiness)
        );

        if ($readinessFilter = $request->input('readiness_status')) {
            if (in_array($readinessFilter, ['siap', 'belum_siap', 'selesai'])) {
                $items = $items->filter(
                    fn ($m) => ($m->registration_readiness['display_status'] ?? 'belum_siap') === $readinessFilter
                )->values();
            }
        }

        $agentInfoFor = function ($m) {
            $reg = $m->registration;
            $agent = null;

            if ($reg) {
                if ($reg->agent) {
                    $agent = $reg->agent;
                } elseif ($reg->creator && $reg->creator->role === 'agen') {
                    $agent = $reg->creator;
                }
            }

            if (!$agent) {
                return ['name' => 'Langsung / Tanpa Agen', 'code' => null];
            }

            return ['name' => $agent->name, 'code' => $agent->agent_code ?? null];
        };

        $agentLabelFor = function ($m) use ($agentInfoFor) {
            $info = $agentInfoFor($m);

            return $info['code'] ? $info['name'] . ' (' . $info['code'] . ')' : $info['name'];
        };

        $filename = 'Laporan_Berkas_Kesiapan_' . $startDate->format('Ymd') . '_' . $endDate->format('Ymd');

        if ($format === 'pdf') {
            @ini_set('memory_limit', '512M');

            $pdf = Pdf::loadView('admin.reports.pdf_berkas_kesiapan', [
                'items' => $items,
                'agentInfoFor' => $agentInfoFor,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        $symbol = fn($key, $m) => $m->doc_eval[$key]['symbol'] ?? '-';

        return response()->streamDownload(function () use ($items, $symbol, $agentLabelFor) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'No. Registrasi', 'Nama Jamaah', 'No. Paspor', 'Paket Ibadah',
                'Agen', 'Identitas (KTP/Akta/Ijazah)', 'KK', 'Paspor (Berkas)', 'Pas Foto',
                'Buku Nikah', 'Vaksin Meningitis', 'Visa', 'Perlengkapan',
                'Status Kesiapan', 'Alasan Belum Siap',
            ]);

            foreach ($items as $idx => $m) {
                $statusLabel = $m->registration_readiness['display_label']
                    ?? ($m->readiness['is_ready'] ? 'Siap' : 'Belum siap');
                $statusKey = $m->registration_readiness['display_status'] ?? null;
                $reasonLabel = in_array($statusKey, ['siap', 'selesai'], true)
                    ? '-'
                    : ($m->readiness_reasons ?: 'Berkas belum lengkap');

                fputcsv($handle, [
                    $idx + 1,
                    $m->registration->registration_number ?? '-',
                    $m->name,
                    $m->no_passport ?: '-',
                    $m->registration->package->name ?? '-',
                    $agentLabelFor($m),
                    $symbol('identity', $m),
                    $symbol('kk', $m),
                    $symbol('passport', $m),
                    $symbol('foto', $m),
                    $symbol('marriage_book', $m),
                    $symbol('vaksin', $m),
                    $symbol('visa', $m),
                    '- (belum dicatat)',
                    $statusLabel,
                    $reasonLabel,
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 4b: Kelengkapan Dokumen (PDF / CSV) — legacy
    // ──────────────────────────────────────────────────────────────────────────
    public function exportDokumen(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $query = RegistrationMember::with(['registration.package', 'registration.user', 'documents.documentType'])
            ->whereHas('registration', function ($q) use ($startDate, $endDate, $request) {
                $q->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', '!=', Registration::STATUS_DIBATALKAN);
                if ($packageId = $request->input('package_id')) {
                    $q->where('package_id', $packageId);
                }
            })
            ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('registration', fn($rq) => $rq->where('registration_number', 'like', "%{$search}%"));
            });
        }

        $items = $query->get()->map(function ($m) {
            $m->doc_eval = $this->evaluateMemberDocuments($m);
            return $m;
        });

        if ($docStatusFilter = $request->input('doc_status')) {
            $targetLabel = match ($docStatusFilter) {
                'lengkap' => 'Lengkap',
                'ditolak' => 'Ditolak',
                default => 'Belum Lengkap',
            };
            $items = $items->filter(fn($m) => $m->doc_eval['overall_status'] === $targetLabel)->values();
        }

        $filename = 'Laporan_Kelengkapan_Dokumen_' . $periodData['startDate']->format('Ymd') . '_' . $periodData['endDate']->format('Ymd');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf_dokumen', [
                'items' => $items,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'No. Registrasi', 'Nama Jamaah', 'KTP/Identitas', 'KK',
                'Paspor', 'Pas Foto', 'Buku Nikah', 'Visa & Vaksin', 'Status Dokumen'
            ]);

            foreach ($items as $idx => $m) {
                fputcsv($handle, [
                    $idx + 1,
                    $m->registration->registration_number ?? '-',
                    $m->name,
                    $m->doc_eval['identity']['symbol'],
                    $m->doc_eval['kk']['symbol'],
                    $m->doc_eval['passport']['symbol'],
                    $m->doc_eval['foto']['symbol'],
                    $m->doc_eval['marriage_book']['symbol'],
                    $m->doc_eval['visa']['symbol'] . ' / ' . $m->doc_eval['vaksin']['symbol'],
                    strtoupper($m->doc_eval['overall_status']),
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 5: Kesiapan Keberangkatan (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportKesiapan(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $query = RegistrationMember::with([
                'registration.package',
                'registration.invoice',
                'registration.payments',
                'registration.user',
                'registration.members.documents.documentType',
                'documents.documentType',
            ])
            ->whereHas('registration', function ($q) use ($startDate, $endDate, $request) {
                $q->where('status', '!=', Registration::STATUS_DIBATALKAN);
                if ($packageId = $request->input('package_id')) {
                    $q->where('package_id', $packageId);
                }
                $q->whereBetween('created_at', [$startDate, $endDate]);
            })
            ->latest('id');

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhereHas('registration', fn($rq) => $rq->where('registration_number', 'like', "%{$search}%"));
            });
        }

        $items = $query->get();
        $registrationReadiness = $this->buildRegistrationReadinessMap($items);
        $items = $items->map(
            fn ($m) => $this->decorateMemberReadiness($m, $registrationReadiness)
        );

        if ($readinessFilter = $request->input('readiness_status')) {
            if (in_array($readinessFilter, ['siap', 'belum_siap', 'selesai'])) {
                $items = $items->filter(
                    fn ($m) => ($m->registration_readiness['display_status'] ?? 'belum_siap') === $readinessFilter
                )->values();
            }
        }

        $filename = 'Laporan_Kesiapan_Keberangkatan_' . $periodData['startDate']->format('Ymd') . '_' . $periodData['endDate']->format('Ymd');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf_kesiapan', [
                'items' => $items,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($items) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'No. Registrasi', 'Nama Jamaah', 'Paket Ibadah', 'Tgl Berangkat',
                'Status Dokumen', 'Status Pembayaran', 'Status Persiapan', 'Status Kesiapan'
            ]);

            foreach ($items as $idx => $m) {
                fputcsv($handle, [
                    $idx + 1,
                    $m->registration->registration_number ?? '-',
                    $m->name,
                    $m->registration->package->name ?? '-',
                    $m->registration->package?->departure_date ? $m->registration->package->departure_date->format('d/m/Y') : '-',
                    $m->readiness['doc_status_label'],
                    $m->readiness['payment_status_label'],
                    $m->readiness['prep_summary'],
                    $m->readiness['readiness_status'],
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 6: Manifest Keberangkatan (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    protected function getManifestMembers(?int $packageId, $startDate, $endDate, ?string $search = null): Collection
    {
        if (!$packageId) {
            return collect();
        }

        $query = RegistrationMember::with([
                'registration.user',
                'registration.package',
                'registration.packageVariant',
                'registration.agent',
                'registration.creator',
                'documents.documentType',
            ])
            ->whereHas('registration', function ($q) use ($packageId, $startDate, $endDate) {
                $q->where('package_id', $packageId)
                  ->whereBetween('created_at', [$startDate, $endDate])
                  ->where('status', '!=', Registration::STATUS_DIBATALKAN)
                  ->where(function ($cq) {
                      $cq->whereNull('cancellation_status')
                         ->orWhere('cancellation_status', '!=', RegistrationCancellation::STATUS_APPROVED);
                  });
            });

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('no_passport', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('registration_id')->get();
    }

    public function exportManifest(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $allPackages = Package::orderBy('departure_date', 'asc')->get();
        $selectedPackageId = $request->input('package_id', $allPackages->first()?->id);
        $selectedPackage = Package::with(['variants.hotelMakkah', 'variants.hotelMadinah', 'variants.airlines'])->find($selectedPackageId);

        $members = $this->getManifestMembers(
            $selectedPackageId ? (int) $selectedPackageId : null,
            $startDate,
            $endDate,
            $request->input('search')
        );

        $filename = 'Manifest_Keberangkatan_' . \Illuminate\Support\Str::slug($selectedPackage->name ?? 'Paket') . '_' . date('Ymd');

        $agentInfoFor = fn($m) => $this->resolveAgentInfo($m->registration);
        $excelText = function ($value) {
            $value = trim((string) $value);
            if ($value === '') {
                return '-';
            }

            return '="' . str_replace('"', '""', $value) . '"';
        };

        if ($format === 'pdf') {
            @ini_set('memory_limit', '512M');

            $pdf = Pdf::loadView('admin.reports.pdf_manifest', [
                'selectedPackage' => $selectedPackage,
                'members' => $members,
                'agentInfoFor' => $agentInfoFor,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($members, $selectedPackage, $agentInfoFor, $excelText) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");
            fputcsv($handle, [
                'No.', 'Nama Jamaah', 'No. Paspor', 'Telepon', 'Jenis Kelamin',
                'Paket Ibadah', 'Varian Paket', 'Kamar', 'Seat', 'Hubungan / Mahram', 'Agen', 'Status'
            ]);

            foreach ($members as $idx => $m) {
                $agent = $agentInfoFor($m);
                fputcsv($handle, [
                    $idx + 1,
                    $m->name,
                    $excelText($m->no_passport),
                    $excelText($m->registration->user->phone ?? ''),
                    $m->gender === 'laki-laki' ? 'L' : 'P',
                    $selectedPackage->name ?? '-',
                    $m->registration->packageVariant->name ?? 'Standar',
                    ucfirst($m->registration->room_type ?? 'Quad'),
                    $m->seat_number ?: '-',
                    $m->relationship_label,
                    $agent['code'] ? $agent['name'] . ' (' . $agent['code'] . ')' : $agent['name'],
                    $m->registration->status_label ?? 'Terdaftar',
                ]);
            }
            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    /**
     * Export manifest per kategori: maskapai, hotel, atau visa.
     */
    public function exportManifestCategory(Request $request, string $category, string $format = 'csv')
    {
        abort_unless(in_array($category, ['maskapai', 'hotel', 'visa'], true), 404);

        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $allPackages = Package::orderBy('departure_date', 'asc')->get();
        $selectedPackageId = $request->input('package_id', $allPackages->first()?->id);
        $selectedPackage = Package::find($selectedPackageId);

        $members = $this->getManifestMembers(
            $selectedPackageId ? (int) $selectedPackageId : null,
            $startDate,
            $endDate,
            $request->input('search')
        );

        $filename = 'Manifest_' . ucfirst($category) . '_'
            . \Illuminate\Support\Str::slug($selectedPackage->name ?? 'Paket') . '_' . date('Ymd');

        $agentInfoFor = fn($m) => $this->resolveAgentInfo($m->registration);
        $visaInfoFor = fn($m) => $this->resolveVisaInfo($m);
        $excelText = function ($value) {
            $value = trim((string) $value);
            if ($value === '') {
                return '-';
            }

            return '="' . str_replace('"', '""', $value) . '"';
        };

        if ($format === 'pdf') {
            @ini_set('memory_limit', '512M');

            $pdf = Pdf::loadView('admin.reports.pdf_manifest_category', [
                'category' => $category,
                'selectedPackage' => $selectedPackage,
                'members' => $members,
                'agentInfoFor' => $agentInfoFor,
                'visaInfoFor' => $visaInfoFor,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($category, $members, $selectedPackage, $agentInfoFor, $visaInfoFor, $excelText) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");

            if ($category === 'maskapai') {
                fputcsv($handle, ['No.', 'Nama Jamaah (Sesuai Paspor)', 'No. Paspor', 'Seat', 'Paket Keberangkatan']);
                foreach ($members as $idx => $m) {
                    fputcsv($handle, [
                        $idx + 1,
                        $m->name,
                        $excelText($m->no_passport),
                        $m->seat_number ?: '-',
                        $selectedPackage->name ?? '-',
                    ]);
                }
            } elseif ($category === 'hotel') {
                fputcsv($handle, ['No.', 'Nama Jamaah', 'Hubungan / Mahram', 'Kamar Hotel', 'Paket Keberangkatan']);
                foreach ($members as $idx => $m) {
                    fputcsv($handle, [
                        $idx + 1,
                        $m->name,
                        $m->relationship_label,
                        ucfirst($m->registration->room_type ?? 'Quad'),
                        $selectedPackage->name ?? '-',
                    ]);
                }
            } else {
                fputcsv($handle, ['No.', 'Nama Jamaah (Sesuai Paspor)', 'No. Paspor', 'Status Visa', 'Verifikasi Visa', 'Berkas Visa', 'Agen']);
                foreach ($members as $idx => $m) {
                    $visa = $visaInfoFor($m);
                    $agent = $agentInfoFor($m);
                    fputcsv($handle, [
                        $idx + 1,
                        $m->name,
                        $excelText($m->no_passport),
                        $visa['status'],
                        $visa['verified_at'],
                        $visa['file'],
                        $agent['code'] ? $agent['name'] . ' (' . $agent['code'] . ')' : $agent['name'],
                    ]);
                }
            }

            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // EXPORT METHOD 7: Rekapitulasi Eksekutif (PDF / CSV)
    // ──────────────────────────────────────────────────────────────────────────
    public function exportRekapitulasi(Request $request, string $format = 'csv')
    {
        $periodData = $this->periodFilterService->parse($request);
        $startDate = $periodData['startDate'];
        $endDate = $periodData['endDate'];

        $allPackages = Package::orderBy('departure_date', 'asc')->get();
        $baseRegs = Registration::query()
            ->whereBetween('created_at', [$startDate, $endDate])
            ->withCount('members')
            ->with(['invoice:id,registration_id,total_price,total_paid,remaining_balance'])
            ->get(['id', 'package_id', 'status', 'agent_id']);

        $activeRegs = $baseRegs->where('status', '!=', Registration::STATUS_DIBATALKAN);
        $confirmedStatuses = $this->confirmedStatuses();

        $totalRegistrations = $baseRegs->count();
        $totalPax = $baseRegs->sum('members_count');
        $totalContract = $activeRegs->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
        $totalPaid = $activeRegs->sum(fn($r) => (float)($r->invoice->total_paid ?? 0));
        $totalOutstanding = $activeRegs->sum(fn($r) => (float)($r->invoice->remaining_balance ?? 0));
        $totalConfirmedPax = $baseRegs->whereIn('status', $confirmedStatuses)->sum('members_count');
        $totalReadyPax = $baseRegs->where('status', Registration::STATUS_BERANGKAT)->sum('members_count');

        $agentRecap = $this->buildAgentRecap($baseRegs);

        $packageBreakdown = $allPackages->map(function ($pkg) use ($baseRegs) {
            $pkgRegs = $baseRegs->where('package_id', $pkg->id);
            $activePkgRegs = $pkgRegs->where('status', '!=', Registration::STATUS_DIBATALKAN);

            $pax = $pkgRegs->sum('members_count');
            $contract = $activePkgRegs->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
            $paid = $activePkgRegs->sum(fn($r) => (float)($r->invoice->total_paid ?? 0));
            $outstanding = $activePkgRegs->sum(fn($r) => (float)($r->invoice->remaining_balance ?? 0));
            $fillPct = $pkg->quota > 0 ? min(100, round(($pax / $pkg->quota) * 100)) : 0;

            return [
                'package' => $pkg,
                'booking_count' => $pkgRegs->count(),
                'pax_count' => $pax,
                'contract_value' => $contract,
                'paid_value' => $paid,
                'outstanding_value' => $outstanding,
                'fill_percentage' => $fillPct,
                'remaining_quota' => max(0, (int) $pkg->quota - (int) $pax),
            ];
        })->filter(fn($item) => $item['booking_count'] > 0 || $item['package']->quota > 0)->values();

        $allStatuses = [
            Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN => 'Menunggu Verifikasi Dokumen',
            Registration::STATUS_MENUNGGU_PEMBAYARAN_DP => 'Menunggu Pembayaran DP',
            Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP => 'Menunggu Verifikasi DP',
            Registration::STATUS_JAMAAH => 'Sudah Terdaftar Resmi',
            Registration::STATUS_CICILAN_PELUNASAN => 'Proses Pelunasan',
            Registration::STATUS_LUNAS => 'Lunas',
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN => 'Dokumen Keberangkatan',
            Registration::STATUS_BERANGKAT => 'Siap Berangkat',
            Registration::STATUS_SELESAI => 'Selesai',
            Registration::STATUS_DIBATALKAN => 'Dibatalkan',
        ];

        $statusBreakdown = collect($allStatuses)->map(function ($label, $statusCode) use ($baseRegs, $totalRegistrations) {
            $statusRegs = $baseRegs->where('status', $statusCode);
            $bCount = $statusRegs->count();
            $paxCount = $statusRegs->sum('members_count');
            $contractValue = $statusRegs->sum(fn($r) => (float)($r->invoice->total_price ?? 0));
            $percentage = $totalRegistrations > 0 ? round(($bCount / $totalRegistrations) * 100, 1) : 0;

            return [
                'code' => $statusCode,
                'label' => $label,
                'booking_count' => $bCount,
                'pax_count' => $paxCount,
                'contract_value' => $contractValue,
                'percentage' => $percentage,
            ];
        })->values();

        $filename = 'Laporan_Rekapitulasi_Eksekutif_' . $periodData['startDate']->format('Ymd') . '_' . $periodData['endDate']->format('Ymd');

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.reports.pdf_rekapitulasi', [
                'summary' => [
                    'totalRegistrations' => $totalRegistrations,
                    'totalPax' => $totalPax,
                    'totalContract' => $totalContract,
                    'totalPaid' => $totalPaid,
                    'totalOutstanding' => $totalOutstanding,
                    'totalConfirmedPax' => $totalConfirmedPax,
                    'totalReadyPax' => $totalReadyPax,
                ],
                'packageBreakdown' => $packageBreakdown,
                'statusBreakdown' => $statusBreakdown,
                'agentRecap' => $agentRecap,
                'periodData' => $periodData,
                'generatedAt' => now(),
            ])->setPaper('a4', 'landscape');

            return $pdf->download($filename . '.pdf');
        }

        return response()->streamDownload(function () use ($packageBreakdown, $statusBreakdown, $agentRecap, $totalRegistrations, $totalPax, $totalContract, $totalPaid, $totalOutstanding, $totalConfirmedPax, $totalReadyPax) {
            $handle = fopen('php://output', 'w');
            fputs($handle, "\xEF\xBB\xBF");

            fputcsv($handle, ['RINGKASAN EKSEKUTIF']);
            fputcsv($handle, ['Total Pendaftar (Booking)', $totalRegistrations]);
            fputcsv($handle, ['Total Jamaah (Pax)', $totalPax]);
            fputcsv($handle, ['Jamaah Terkonfirmasi', $totalConfirmedPax]);
            fputcsv($handle, ['Jamaah Siap Berangkat', $totalReadyPax]);
            fputcsv($handle, ['Total Nilai Kontrak (Rp)', $totalContract]);
            fputcsv($handle, ['Total Pembayaran Masuk (Rp)', $totalPaid]);
            fputcsv($handle, ['Total Sisa Piutang (Rp)', $totalOutstanding]);
            fputcsv($handle, []);

            fputcsv($handle, ['BREAKDOWN BERDASARKAN PAKET']);
            fputcsv($handle, ['No.', 'Nama Paket', 'Tgl Berangkat', 'Kuota', 'Booking', 'Pax', 'Nilai Kontrak (Rp)', 'Kas Masuk (Rp)', 'Sisa Piutang (Rp)', 'Sisa Kuota', 'Keterisian (%)']);
            foreach ($packageBreakdown as $idx => $pb) {
                fputcsv($handle, [
                    $idx + 1,
                    $pb['package']->name,
                    $pb['package']->departure_date ? $pb['package']->departure_date->format('d/m/Y') : '-',
                    $pb['package']->quota,
                    $pb['booking_count'],
                    $pb['pax_count'],
                    $pb['contract_value'],
                    $pb['paid_value'],
                    $pb['outstanding_value'],
                    $pb['remaining_quota'],
                    $pb['fill_percentage'] . '%',
                ]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['BREAKDOWN BERDASARKAN STATUS']);
            fputcsv($handle, ['No.', 'Status Pendaftaran', 'Jumlah Booking', 'Jumlah Pax', 'Nilai Kontrak (Rp)', 'Persentase (%)']);
            foreach ($statusBreakdown as $idx => $sb) {
                fputcsv($handle, [
                    $idx + 1,
                    $sb['label'],
                    $sb['booking_count'],
                    $sb['pax_count'],
                    $sb['contract_value'],
                    $sb['percentage'] . '%',
                ]);
            }
            fputcsv($handle, []);

            fputcsv($handle, ['REKAP PER AGEN']);
            fputcsv($handle, ['No.', 'Nama Agen', 'Kode Agen', 'Jumlah Pendaftar', 'Jamaah Terkonfirmasi', 'Total Pembayaran Masuk (Rp)']);
            foreach ($agentRecap as $idx => $ar) {
                fputcsv($handle, [
                    $idx + 1,
                    $ar['label'],
                    $ar['agent']->agent_code ?? '-',
                    $ar['registration_count'],
                    $ar['confirmed_pax'],
                    $ar['paid_value'],
                ]);
            }

            fclose($handle);
        }, $filename . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ]);
    }

    // ──────────────────────────────────────────────────────────────────────────
    // HELPER METHODS
    // ──────────────────────────────────────────────────────────────────────────

    /**
     * Resolusi nama tab dari request (termasuk backward compatible alias)
     */
    protected function resolveTab(?string $tab): string
    {
        return match ($tab) {
            'jamaah', 'pendaftaran', 'data-jamaah' => 'pendaftaran-jamaah',
            'dokumen', 'kesiapan' => 'berkas-kesiapan',
            'piutang' => 'pembayaran',
            'keberangkatan' => 'manifest',
            'pendaftaran-jamaah', 'pembayaran', 'berkas-kesiapan', 'manifest', 'rekapitulasi' => $tab,
            default => 'rekapitulasi',
        };
    }

    /**
     * Kelompok status pendaftaran untuk tab Pendaftaran & Jamaah.
     */
    protected function registrationStatusGroups(): array
    {
        return [
            'calon' => [
                Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
            ],
            'terkonfirmasi' => [
                Registration::STATUS_JAMAAH,
                Registration::STATUS_CICILAN_PELUNASAN,
                Registration::STATUS_LUNAS,
                Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
            ],
            'batal' => [
                Registration::STATUS_DIBATALKAN,
            ],
            'sudah_berangkat' => [
                Registration::STATUS_BERANGKAT,
                Registration::STATUS_SELESAI,
            ],
        ];
    }

    /**
     * Peta kode status => key kelompok (calon/terkonfirmasi/batal/sudah_berangkat).
     */
    protected function registrationStatusGroupByCode(): array
    {
        $map = [];
        foreach ($this->registrationStatusGroups() as $key => $codes) {
            foreach ($codes as $code) {
                $map[$code] = $key;
            }
        }

        return $map;
    }

    /**
     * Status pendaftaran yang dianggap sudah terkonfirmasi sebagai jamaah.
     */
    protected function confirmedStatuses(): array
    {
        return [
            Registration::STATUS_JAMAAH,
            Registration::STATUS_CICILAN_PELUNASAN,
            Registration::STATUS_LUNAS,
            Registration::STATUS_MENUNGGU_KELENGKAPAN_KEBERANGKATAN,
            Registration::STATUS_BERANGKAT,
            Registration::STATUS_SELESAI,
        ];
    }

    /**
     * Bangun rekap performa per agen dari koleksi registrasi periode aktif.
     *
     * @param  Collection  $baseRegs  Registrasi dengan kolom id, package_id, status, agent_id,
     *                                members_count, dan relasi invoice.
     */
    protected function buildAgentRecap(Collection $baseRegs): array
    {
        $confirmedStatuses = $this->confirmedStatuses();

        $agentIds = $baseRegs->pluck('agent_id')->filter()->unique()->values();

        $agents = User::query()
            ->where('role', 'agen')
            ->orWhereIn('id', $agentIds)
            ->orderBy('name')
            ->get(['id', 'name', 'agent_code']);

        $rows = [];

        foreach ($agents as $agent) {
            $regs = $baseRegs->where('agent_id', $agent->id);
            $activeRegs = $regs->where('status', '!=', Registration::STATUS_DIBATALKAN);
            $paid = $activeRegs->sum(fn($r) => (float) ($r->invoice->total_paid ?? 0));

            $rows[] = [
                'agent' => $agent,
                'agent_id' => $agent->id,
                'is_direct' => false,
                'label' => $agent->name,
                'registration_count' => $regs->count(),
                'confirmed_pax' => $regs->whereIn('status', $confirmedStatuses)->sum('members_count'),
                'paid_value' => $paid,
            ];
        }

        // Pendaftaran tanpa agen.
        $directRegs = $baseRegs->whereNull('agent_id');
        $directActive = $directRegs->where('status', '!=', Registration::STATUS_DIBATALKAN);
        $directPaid = $directActive->sum(fn($r) => (float) ($r->invoice->total_paid ?? 0));

        $rows[] = [
            'agent' => null,
            'agent_id' => null,
            'is_direct' => true,
            'label' => 'Langsung / Tanpa Agen',
            'registration_count' => $directRegs->count(),
            'confirmed_pax' => $directRegs->whereIn('status', $confirmedStatuses)->sum('members_count'),
            'paid_value' => $directPaid,
        ];

        usort($rows, fn($a, $b) => $b['paid_value'] <=> $a['paid_value']);

        return $rows;
    }

    /**
     * Masking nomor NIK untuk privasi (e.g. 327312******0001)
     */
    public function maskNik(?string $nik): string
    {
        if (!$nik) return '-';
        $digits = preg_replace('/[^0-9]/', '', $nik);
        $len = strlen($digits);
        if ($len <= 8) return $digits;
        return substr($digits, 0, 6) . '******' . substr($digits, -4);
    }

    /**
     * Masking nomor Paspor (e.g. B71****6)
     */
    public function maskPassport(?string $passport): string
    {
        if (!$passport) return '-';
        $passport = trim($passport);
        $len = strlen($passport);
        if ($len <= 4) return $passport;
        return substr($passport, 0, 2) . '****' . substr($passport, -2);
    }

    /**
     * Info agen untuk manifest: nama + kode, atau langsung / tanpa agen.
     * Data lama yang belum punya agent_id tetap memakai created_by jika agen.
     */
    protected function resolveAgentInfo(?Registration $registration): array
    {
        $agent = null;

        if ($registration) {
            if ($registration->agent) {
                $agent = $registration->agent;
            } elseif ($registration->creator && $registration->creator->role === 'agen') {
                $agent = $registration->creator;
            }
        }

        if (!$agent) {
            return ['name' => 'Langsung / Tanpa Agen', 'code' => null];
        }

        return ['name' => $agent->name, 'code' => $agent->agent_code ?? null];
    }

    /**
     * Ringkasan data visa per jamaah untuk export kategori Visa.
     */
    protected function resolveVisaInfo(RegistrationMember $member): array
    {
        $documents = $member->relationLoaded('documents')
            ? $member->documents
            : $member->documents()->with('documentType')->get();

        $visa = $documents->first(fn($doc) => $doc->documentType?->code === DocumentType::CODE_VISA);

        if (!$visa) {
            return [
                'status' => 'Belum Ada',
                'verified_at' => '-',
                'file' => 'Belum ada',
            ];
        }

        $status = match ($visa->status) {
            'valid', 'disetujui' => 'Valid',
            'ditolak' => 'Ditolak',
            'perlu_perbaikan' => 'Perlu Perbaikan',
            default => 'Menunggu Verifikasi',
        };

        return [
            'status' => $status,
            'verified_at' => $visa->verified_at ? $visa->verified_at->translatedFormat('d M Y, H:i') . ' WIB' : '-',
            'file' => $visa->file_path ? 'Tersedia' : 'Belum ada',
        ];
    }

    /**
     * Evaluasi kelengkapan dokumen per jamaah.
     *
     * Bentuk array dipertahankan untuk kompatibilitas tab Dokumen, export
     * dokumen, dan PDF dokumen. Seluruh state berasal dari DocumentReadinessService.
     */
    public function evaluateMemberDocuments(RegistrationMember $member): array
    {
        $evaluation = $this->readinessService->documentEvaluation($member);

        return [
            'identity' => $evaluation['identity'],
            'kk' => $evaluation['kk'],
            'passport' => $evaluation['passport'],
            'foto' => $evaluation['foto'],
            'marriage_book' => $evaluation['marriage_book'],
            'visa' => $evaluation['visa'],
            'vaksin' => $evaluation['vaksin'],
            'overall_status' => $evaluation['overall_status'],
            'is_stage_one_complete' => $evaluation['is_stage_one_complete'],
            'is_stage_seven_complete' => $evaluation['is_stage_seven_complete'],
            'documents' => $evaluation['documents'],
            'blockers' => $evaluation['blockers'],
        ];
    }

    /**
     * Evaluasi kesiapan per jamaah (dokumen + pembayaran, tanpa syarat status).
     */
    public function evaluateMemberReadiness(RegistrationMember $member, array $docEval = []): array
    {
        $readiness = $this->readinessService->memberReadiness($member);
        $indicators = $docEval ?: $readiness['indicators'];

        $prepItems = [];
        $prepMap = [
            'passport' => 'Paspor Valid',
            'visa' => 'Visa Valid',
            'vaksin' => 'Vaksin Valid',
        ];
        foreach ($prepMap as $key => $label) {
            if (($indicators[$key]['state'] ?? null) === DocumentReadinessService::STATE_VALID) {
                $prepItems[] = $label;
            }
        }

        $isCompleted = $member->registration
            && $member->registration->status === Registration::STATUS_SELESAI;

        $readinessStatus = $isCompleted
            ? 'SELESAI'
            : ($readiness['is_ready'] ? 'SIAP' : 'BELUM SIAP');

        return [
            'is_paid' => $readiness['is_paid'],
            'payment_status_label' => $readiness['is_paid'] ? 'Lunas' : 'Belum Lunas',
            'doc_status_label' => $readiness['is_doc_complete'] ? 'Lengkap' : 'Belum Lengkap',
            'prep_summary' => $prepItems ? implode(', ', $prepItems) : 'Menunggu Berkas',
            'readiness_status' => $readinessStatus,
            'readiness_label' => $isCompleted ? 'Selesai' : ($readiness['is_ready'] ? 'Siap' : 'Belum siap'),
            'is_ready' => $readiness['is_ready'],
            'is_completed' => $isCompleted,
            'has_pending_payment' => $readiness['has_pending_payment'],
            'remaining_balance' => $readiness['remaining_balance'],
            'reasons' => $readiness['reasons'],
            'reasons_text' => $readiness['reasons_text'],
        ];
    }

    /**
     * Alasan "Belum siap" (dokumen + pembayaran) dari service bersama.
     */
    protected function buildReadinessReasons(RegistrationMember $member, array $docEval, array $readiness): string
    {
        return $readiness['reasons_text'] ?? '';
    }

    /**
     * Hitung kesiapan tingkat pendaftaran sekali per pendaftaran.
     *
     * @return array<int, array<string, mixed>>
     */
    protected function buildRegistrationReadinessMap(Collection $members): array
    {
        $map = [];

        foreach ($members->pluck('registration')->filter()->unique('id') as $registration) {
            $map[$registration->id] = $this->readinessService->registrationReadiness(
                $registration,
                requireBerangkat: false
            );
        }

        return $map;
    }

    /**
     * Lampirkan hasil evaluasi ke model anggota agar view tidak memicu query baru.
     */
    protected function decorateMemberReadiness(RegistrationMember $member, array $registrationReadiness): RegistrationMember
    {
        $member->doc_eval = $this->evaluateMemberDocuments($member);
        $member->readiness = $this->evaluateMemberReadiness($member, $member->doc_eval);
        $member->registration_readiness = $registrationReadiness[$member->registration_id] ?? null;
        $member->readiness_reasons = $member->registration_readiness['reasons_text']
            ?? $member->readiness['reasons_text']
            ?? '';

        return $member;
    }
}
