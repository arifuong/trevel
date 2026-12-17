<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\DummyDataService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

/**
 * Developer Tools: Generate Data Dummy (khusus admin / super_admin).
 *
 * Seluruh aksi memakai DummyDataService yang menandai data dengan is_dummy
 * sehingga penghapusan hanya menyentuh data dummy.
 */
class DummyDataController extends Controller
{
    public function index(DummyDataService $service)
    {
        return view('admin.developer-tools.dummy-data', [
            'stats' => $service->stats(),
            'packageCounts' => DummyDataService::PACKAGE_COUNTS,
            'jamaahCounts' => DummyDataService::JAMAHA_COUNTS,
            'isProduction' => app()->environment('production'),
        ]);
    }

    public function generatePackages(Request $request, DummyDataService $service): RedirectResponse
    {
        $validated = $request->validate([
            'count' => ['required', 'integer', 'in:' . implode(',', DummyDataService::PACKAGE_COUNTS)],
        ]);

        try {
            $result = $service->generatePackages((int) $validated['count']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record(
            'dummy_packages_generated',
            "Generate data dummy paket: {$result['created']} berhasil, {$result['failed']} gagal."
        );

        return back()
            ->with('success', "Generate Dummy Paket selesai: {$result['created']} paket dibuat, {$result['failed']} gagal.")
            ->with('dummy_result', $this->presentResult('Generate Dummy Paket', $result));
    }

    public function generateJamaah(Request $request, DummyDataService $service): RedirectResponse
    {
        $validated = $request->validate([
            'count' => ['required', 'integer', 'in:' . implode(',', DummyDataService::JAMAHA_COUNTS)],
        ]);

        try {
            $result = $service->generateJamaah((int) $validated['count']);
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record(
            'dummy_jamaah_generated',
            "Generate data dummy jamaah: {$result['created']} pendaftaran berhasil, {$result['failed']} gagal."
        );

        return back()
            ->with('success', "Generate Dummy Jamaah selesai: {$result['created']} pendaftaran dibuat, {$result['failed']} gagal.")
            ->with('dummy_result', $this->presentResult('Generate Dummy Jamaah', $result));
    }

    public function destroyPackages(DummyDataService $service): RedirectResponse
    {
        try {
            $result = $service->deleteDummyPackages();
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record(
            'dummy_packages_deleted',
            "Hapus data dummy paket: {$result['created']} dihapus, {$result['skipped']} dilewati."
        );

        $message = "Hapus Dummy Paket selesai: {$result['created']} paket dihapus, {$result['skipped']} dilewati (masih direferensikan pendaftaran).";

        return back()
            ->with('success', $message)
            ->with('dummy_result', $this->presentResult('Hapus Dummy Paket', $result));
    }

    public function destroyJamaah(DummyDataService $service): RedirectResponse
    {
        try {
            $result = $service->deleteDummyJamaah();
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record(
            'dummy_jamaah_deleted',
            "Hapus data dummy jamaah: {$result['created']} pendaftaran dihapus."
        );

        return back()
            ->with('success', "Hapus Dummy Jamaah selesai: {$result['created']} pendaftaran dummy dihapus.")
            ->with('dummy_result', $this->presentResult('Hapus Dummy Jamaah', $result));
    }

    public function destroyAll(DummyDataService $service): RedirectResponse
    {
        try {
            $result = $service->deleteAllDummy();
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        AuditLog::record(
            'dummy_all_deleted',
            "Hapus semua data dummy: {$result['created']} data utama dihapus, {$result['skipped']} paket dilewati."
        );

        $message = "Hapus Semua Data Dummy selesai: {$result['created']} data utama dihapus";
        if ($result['skipped'] > 0) {
            $message .= ", {$result['skipped']} paket dilewati karena masih dipakai data non-dummy";
        }
        $message .= '.';

        return back()
            ->with('success', $message)
            ->with('dummy_result', $this->presentResult('Hapus Semua Data Dummy', $result));
    }

    /**
     * @param  array{created: int, failed: int, relations: int, duration_ms: float, errors: array<int, string>, skipped: int}  $result
     * @return array<string, mixed>
     */
    private function presentResult(string $label, array $result): array
    {
        return [
            'label' => $label,
            'created' => $result['created'],
            'failed' => $result['failed'],
            'relations' => $result['relations'],
            'skipped' => $result['skipped'],
            'duration_ms' => $result['duration_ms'],
            'errors' => $result['errors'],
        ];
    }
}
