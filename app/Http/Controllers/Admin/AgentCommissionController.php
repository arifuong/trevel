<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AgentCommission;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class AgentCommissionController extends Controller
{
    public function index(Request $request)
    {
        $query = AgentCommission::with(['agent', 'registration.user', 'registration.package']);
        $status = $request->input('status');
        if ($status === null) {
            $query->orderByRaw("CASE status WHEN 'estimated' THEN 0 WHEN 'approved' THEN 1 ELSE 2 END");
        }
        $query->latest();
        if ($status) {
            $query->where('status', $status);
        }

        return view('admin.commissions.index', ['commissions' => $query->paginate(25)->withQueryString()]);
    }

    public function markPaid(Request $request, AgentCommission $commission)
    {
        if ($commission->status !== AgentCommission::STATUS_APPROVED) {
            return back()->with('error', 'Komisi hanya dapat dicairkan setelah disetujui.');
        }

        $commission->update([
            'status' => AgentCommission::STATUS_PAID,
            'paid_at' => now(),
            'paid_by' => $request->user()->id,
        ]);

        AuditLog::record('agent_commission_paid', "Komisi agen {$commission->agent->name} sebesar Rp " . number_format((float) $commission->amount, 0, ',', '.') . ' dicatat telah dicairkan.', $commission);

        return back()->with('success', 'Komisi ditandai telah dicairkan.');
    }
}
