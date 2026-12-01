<?php

namespace App\Services;

use App\Models\AgentCommission;
use App\Models\AgentCommissionRule;
use App\Models\Registration;
use App\Models\Payment;

class AgentCommissionService
{
    public function createEstimate(Registration $registration): ?AgentCommission
    {
        if (!$registration->agent_id) {
            return null;
        }

        $rule = AgentCommissionRule::where('package_id', $registration->package_id)
            ->where('is_active', true)
            ->first();
        if (!$rule) {
            return null;
        }

        $base = (float) $registration->calculateOfficialTotalPrice();
        $amount = $rule->type === 'percentage'
            ? round($base * ((float) $rule->value / 100), 2)
            : (float) $rule->value;

        return AgentCommission::firstOrCreate(
            ['registration_id' => $registration->id],
            [
                'agent_id' => $registration->agent_id,
                'amount' => $amount,
                'rule_type' => $rule->type,
                'rule_value' => $rule->value,
                'status' => AgentCommission::STATUS_ESTIMATED,
            ]
        );
    }

    public function approveIfPaidInFull(Registration $registration, ?int $approverId = null): void
    {
        $invoice = $registration->invoice;
        $fullyPaid = $invoice
            ? (float) $invoice->remaining_balance <= 0
            : (float) $registration->payments()->where('status', Payment::STATUS_DISETUJUI)->sum('amount') >= (float) $registration->calculateOfficialTotalPrice();

        if (!$fullyPaid) {
            return;
        }

        $commission = AgentCommission::where('registration_id', $registration->id)->first()
            ?? $this->createEstimate($registration);

        if ($commission && $commission->status === AgentCommission::STATUS_ESTIMATED) {
            $commission->update([
                'status' => AgentCommission::STATUS_APPROVED,
                'approved_by' => $approverId ?? auth()->id(),
                'approved_at' => now(),
            ]);
        }
    }
}
