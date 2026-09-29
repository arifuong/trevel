<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Registration;
use App\Models\RegistrationMember;
use Illuminate\Http\Request;

class JamaahController extends Controller
{
    /**
     * Tampilkan daftar SELURUH jamaah dari tabel registration_members.
     *
     * Setiap baris = 1 jamaah individu per booking.
     * Termasuk jamaah yang TIDAK punya akun login sendiri
     * (anak, pasangan, saudara yang didaftarkan oleh Penanggung Jawab).
     */
    public function index(Request $request)
    {
        $query = RegistrationMember::query()
            ->with([
                'registration' => function ($q) {
                    $q->with(['package', 'invoice', 'user:id,name,email,phone']);
                },
            ])
            ->latest('registration_members.created_at');

        // 1. Pencarian Server-Side (Nama Jamaah, NIK, No. KK, No. Paspor)
        if ($search = trim($request->input('search', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('no_kk', 'like', "%{$search}%")
                  ->orWhere('no_passport', 'like', "%{$search}%")
                  ->orWhere('birth_place', 'like', "%{$search}%")
                  ->orWhereHas('registration.user', function ($uq) use ($search) {
                      $uq->where('phone', 'like', "%{$search}%");
                  });
            });
        }

        // 2. Filter Status Booking / Pendaftaran
        if ($status = $request->input('status')) {
            if ($status === 'menunggu') {
                $query->whereHas('registration', function ($q) {
                    $q->whereIn('status', [
                        Registration::STATUS_MENUNGGU_VERIFIKASI_DOKUMEN,
                        Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                        Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
                    ]);
                });
            } elseif ($status === 'terverifikasi') {
                $query->whereHas('registration', function ($q) {
                    $q->whereIn('status', [
                        Registration::STATUS_JAMAAH,
                        Registration::STATUS_CICILAN_PELUNASAN,
                        Registration::STATUS_LUNAS,
                        Registration::STATUS_BERANGKAT,
                    ]);
                });
            } elseif ($status === 'pembayaran') {
                $query->whereHas('registration', function ($q) {
                    $q->whereIn('status', [
                        Registration::STATUS_MENUNGGU_PEMBAYARAN_DP,
                        Registration::STATUS_MENUNGGU_VERIFIKASI_PEMBAYARAN_DP,
                        Registration::STATUS_CICILAN_PELUNASAN,
                    ]);
                });
            } elseif ($status === 'dibatalkan') {
                $query->whereHas('registration', function ($q) {
                    $q->where('status', Registration::STATUS_DIBATALKAN)
                      ->orWhere('cancellation_status', 'approved');
                });
            } elseif ($status === 'selesai') {
                $query->whereHas('registration', function ($q) {
                    $q->where('status', Registration::STATUS_SELESAI);
                });
            } else {
                $query->whereHas('registration', function ($q) use ($status) {
                    $q->where('status', $status);
                });
            }
        }

        // 3. Filter Status Dokumen (langsung pada registration_members)
        if ($docStatus = $request->input('doc_status')) {
            $query->where('document_status', $docStatus);
        }

        // 4. Filter Hubungan Keluarga
        if ($relationship = $request->input('relationship')) {
            $query->where('relationship', $relationship);
        }

        // 5. Pagination
        $jamaahMembers = $query->paginate(15)->withQueryString();

        return view('admin.jamaah.index', [
            'jamaahMembers' => $jamaahMembers,
        ]);
    }
}
