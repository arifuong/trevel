<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SystemSetting;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class SystemSettingController extends Controller
{
    /**
     * Tampilkan halaman Pengaturan Sistem.
     */
    public function index()
    {
        $dpPercentage = (int) SystemSetting::get('dp_percentage', 30);

        return view('admin.settings.index', compact('dpPercentage'));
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
}
