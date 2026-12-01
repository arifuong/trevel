<?php

namespace App\Http\Controllers\Agen;

use App\Http\Controllers\Controller;
use App\Models\AgentCommission;

class CommissionController extends Controller
{
    public function index()
    {
        $commissions = AgentCommission::with(['registration.user', 'registration.package'])
            ->where('agent_id', auth()->id())
            ->latest()
            ->paginate(20);

        $totals = AgentCommission::where('agent_id', auth()->id())
            ->selectRaw("SUM(CASE WHEN status = 'estimated' THEN amount ELSE 0 END) as estimated_total")
            ->selectRaw("SUM(CASE WHEN status = 'approved' THEN amount ELSE 0 END) as approved_total")
            ->selectRaw("SUM(CASE WHEN status = 'paid' THEN amount ELSE 0 END) as paid_total")
            ->first();

        return view('agen.commissions.index', compact('commissions', 'totals'));
    }
}
