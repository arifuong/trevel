<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\AuditLog;
use App\Models\AgentCommissionRule;
use App\Models\Package;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    /**
     * Tampilkan halaman Pengaturan Sistem.
     */
    public function index()
    {
        $dpPercentage = (int) SystemSetting::get('dp_percentage', 30);
        $packages = Package::with('agentCommissionRule')->orderBy('name')->get();

        return view('admin.settings.index', compact('dpPercentage', 'packages'));
    }

    /**
     * Simpan pembaruan pengaturan sistem.
     */
    public function update(Request $request)
    {
        $validated = $request->validate([
            'dp_percentage' => ['required', 'integer', 'min:1', 'max:100'],
        ], [
            'dp_percentage.required' => 'Persentase DP minimum wajib diisi.',
            'dp_percentage.integer' => 'Persentase DP harus berupa bilangan bulat.',
            'dp_percentage.min' => 'Persentase DP minimal 1%.',
            'dp_percentage.max' => 'Persentase DP maksimal 100%.',
        ]);

        $previous = SystemSetting::get('dp_percentage', 30);
        SystemSetting::set(
            'dp_percentage',
            $validated['dp_percentage'],
            'integer',
            'Persentase DP Minimum (% dari total tagihan booking)'
        );

        AuditLog::record('system_setting_updated', "Persentase DP minimum diubah dari {$previous}% menjadi {$validated['dp_percentage']}%.");

        return redirect()->route('admin.settings.index')
            ->with('success', 'Pengaturan sistem berhasil diperbarui. Persentase DP minimum kini ' . $validated['dp_percentage'] . '%.');
    }

    public function updateCommissionRules(Request $request)
    {
        abort_unless($request->user()->isSuperAdmin(), 403, 'Hanya Super Admin yang dapat mengubah aturan komisi.');
        $validated = $request->validate([
            'rules' => ['required', 'array'],
            'rules.*.type' => ['nullable', 'in:fixed,percentage'],
            'rules.*.value' => ['nullable', 'numeric', 'min:0', 'max:1000000000'],
            'rules.*.is_active' => ['nullable', 'boolean'],
        ]);

        foreach ($validated['rules'] as $packageId => $ruleData) {
            if (($ruleData['type'] ?? 'fixed') === 'percentage' && (float) ($ruleData['value'] ?? 0) > 100) {
                return back()->withErrors(["rules.{$packageId}.value" => 'Komisi persentase tidak boleh lebih dari 100%.'])->withInput();
            }
        }

        foreach ($validated['rules'] as $packageId => $ruleData) {
            $package = Package::findOrFail((int) $packageId);
            $value = (float) ($ruleData['value'] ?? 0);
            $type = $ruleData['type'] ?? 'fixed';
            $rule = AgentCommissionRule::updateOrCreate(
                ['package_id' => $package->id],
                [
                    'type' => $type,
                    'value' => $value,
                    'is_active' => $value > 0 && $request->boolean("rules.{$packageId}.is_active"),
                    'updated_by' => auth()->id(),
                ]
            );

            AuditLog::record('agent_commission_rule_updated', "Aturan komisi untuk paket {$package->name} diubah menjadi " . ($rule->is_active ? ($rule->type === 'percentage' ? $rule->value . '%' : 'Rp ' . number_format((float) $rule->value, 0, ',', '.')) : 'nonaktif') . '.', $rule);
        }

        return redirect()->route('admin.settings.index')->with('success', 'Aturan komisi agen berhasil disimpan. Aturan hanya berlaku untuk pendaftaran baru.');
    }
}
