<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\GoogleAuthController;
use App\Http\Controllers\Jamaah\DashboardController as JamaahDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ManualRegistrationController;
use App\Http\Controllers\Agen\AgenBookingController;

/*
|--------------------------------------------------------------------------
| Web Routes - PT. Zein Internasional
|--------------------------------------------------------------------------
| Landing page, autentikasi, dan halaman informasi travel Umrah & Haji Khusus.
*/

// ═══════════════════════════════════════════════════════
// Landing Page (Single Page dengan Anchor Navigation)
// ═══════════════════════════════════════════════════════
Route::get('/', [LandingController::class, 'index'])->name('home');

// Halaman Detail Terpisah
Route::get('/profil', [LandingController::class, 'profil'])->name('profil');
Route::get('/legalitas', [LandingController::class, 'legalitas'])->name('legalitas');
Route::get('/paket', [LandingController::class, 'paket'])->name('paket');
Route::get('/paket/{slug}', [LandingController::class, 'paketDetail'])->name('paket.detail');
Route::get('/detail-paket/{slug}', fn($slug) => redirect()->route('paket.detail', $slug))->name('paket.detail.alias');
Route::get('/paket/{slug}/daftar', [LandingController::class, 'paketDaftar'])->name('paket.daftar');
Route::get('/galeri', [LandingController::class, 'galeri'])->name('galeri');
Route::get('/kontak', [LandingController::class, 'kontak'])->name('kontak');

// ═══════════════════════════════════════════════════════
// Delivery Gambar Publik On-Demand & Cache WebP
// ═══════════════════════════════════════════════════════
Route::get('/img/{path}', [\App\Http\Controllers\ImageDeliveryController::class, 'deliver'])
    ->where('path', '.*')
    ->middleware('throttle:120,1')
    ->name('images.deliver');


// ═══════════════════════════════════════════════════════
// Satu portal login (PRD Section 6.1: Registrasi & Login)
// ═══════════════════════════════════════════════════════
Route::middleware('guest')->group(function () {
    Route::get('/lupa-password', [PasswordResetController::class, 'requestForm'])->name('password.request');
    Route::post('/lupa-password', [PasswordResetController::class, 'emailLink'])->middleware('throttle:5,1')->name('password.email');
    Route::get('/reset-password/{token}', [PasswordResetController::class, 'resetForm'])->name('password.reset');
    Route::post('/reset-password', [PasswordResetController::class, 'reset'])->name('password.update');
    // Registrasi
    Route::get('/daftar', [RegisterController::class, 'showForm'])->name('register');
    Route::post('/daftar', [RegisterController::class, 'register'])->middleware('throttle:5,1');

    // Login Jamaah
    Route::get('/login', [LoginController::class, 'showForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');

    // Google OAuth 2.0 (Better Auth)
    Route::get('/auth/google', [GoogleAuthController::class, 'redirect'])
        ->middleware('throttle:10,1')
        ->name('auth.google');
    Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])
        ->middleware('throttle:10,1')
        ->name('auth.google.callback');

});

// Logout (accessible when authenticated)
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ═══════════════════════════════════════════════════════
// Area Jamaah (Protected: role jamaah)
// ═══════════════════════════════════════════════════════
Route::middleware(['auth', 'jamaah'])->group(function () {
    // PRD: Halaman "Status Pendaftaran Saya" (/my-registration)
    Route::get('/my-registration', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'show'])->name('jamaah.my-registration');
    Route::get('/portal/riwayat', fn() => redirect()->route('jamaah.history'));

    Route::prefix('jamaah')->name('jamaah.')->group(function () {
        Route::get('/dashboard', [JamaahDashboardController::class, 'index'])->name('dashboard');
        Route::get('/riwayat', [\App\Http\Controllers\Jamaah\HistoryController::class, 'index'])->name('history');
        Route::get('/pendaftaran', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'create'])->name('registration.create');
        Route::post('/pendaftaran', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'store'])->name('registration.store');
        Route::get('/status-pendaftaran', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'show'])->name('registration.status');

        // PRD Section 6.4: Pembayaran DP
        Route::get('/pembayaran-dp', [\App\Http\Controllers\Jamaah\PaymentController::class, 'createDp'])->name('payment.dp');
        Route::post('/pembayaran-dp', [\App\Http\Controllers\Jamaah\PaymentController::class, 'storeDp'])->name('payment.dp.store');

        // PRD Section 6.5: Pelunasan Bertahap / Tabungan Umrah
        Route::get('/pelunasan', [\App\Http\Controllers\Jamaah\PaymentController::class, 'createPelunasan'])->name('payment.pelunasan');
        Route::post('/pelunasan', [\App\Http\Controllers\Jamaah\PaymentController::class, 'storePelunasan'])->name('payment.pelunasan.store');

        // PRD Section 6.10: Pembatalan Pendaftaran & Refund Simulation
        Route::get('/pembatalan', [\App\Http\Controllers\Jamaah\CancellationController::class, 'show'])->name('registration.cancel');
        Route::post('/pembatalan', [\App\Http\Controllers\Jamaah\CancellationController::class, 'cancel'])->name('registration.cancel.process');

        // Penggantian / Re-upload Dokumen Jamaah
        Route::post('/members/{member}/documents', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'updateMemberDocument'])->name('members.documents.update');
        Route::post('/members/{member}/departure-documents/{documentType}', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'uploadDepartureDocument'])->name('members.departure-documents.upload');
        Route::post('/members/{member}/update-has-ktp', [\App\Http\Controllers\Jamaah\RegistrationController::class, 'updateHasKtp'])->name('members.update-has-ktp');

        // Profil Jamaah
        Route::get('/profil', [\App\Http\Controllers\Jamaah\ProfileController::class, 'show'])->name('profile');
        Route::put('/profil', [\App\Http\Controllers\Jamaah\ProfileController::class, 'update'])->name('profile.update');
        Route::post('/profil/foto', [\App\Http\Controllers\Jamaah\ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
        Route::delete('/profil/foto', [\App\Http\Controllers\Jamaah\ProfileController::class, 'deletePhoto'])->name('profile.photo.delete');
        Route::put('/profil/password', [\App\Http\Controllers\Jamaah\ProfileController::class, 'updatePassword'])->name('profile.password.update');

        // OCR Parser Route
        Route::post('/ocr/parse', [\App\Http\Controllers\Jamaah\OcrController::class, 'parse'])->name('ocr.parse');
    });
});

// ═══════════════════════════════════════════════════════
// Alias lama admin tetap tersedia dan mengarah ke portal login tunggal.
// ═══════════════════════════════════════════════════════
Route::prefix('admin')->group(function () {
    Route::middleware('guest')->group(function () {
        Route::redirect('/login', '/login')->name('admin.login');
        Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:5,1');
    });

    Route::post('/logout', [LoginController::class, 'logout'])->name('admin.logout')->middleware('auth');

    // Admin area (Protected: role admin)
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('admin.dashboard');
        Route::resource('packages', \App\Http\Controllers\Admin\PackageController::class)->names('admin.packages');
        
        Route::post('packages/{package}/upload-photo', [\App\Http\Controllers\Admin\PackageController::class, 'uploadPhoto'])->name('admin.packages.upload-photo');
        
        // Sub-Paket / Varian
        Route::get('packages/{package}/variants/create', [\App\Http\Controllers\Admin\PackageVariantController::class, 'create'])->name('admin.packages.variants.create');
        Route::post('packages/{package}/variants', [\App\Http\Controllers\Admin\PackageVariantController::class, 'store'])->name('admin.packages.variants.store');
        Route::get('packages/{package}/variants/{variant}/edit', [\App\Http\Controllers\Admin\PackageVariantController::class, 'edit'])->name('admin.packages.variants.edit');
        Route::put('packages/{package}/variants/{variant}', [\App\Http\Controllers\Admin\PackageVariantController::class, 'update'])->name('admin.packages.variants.update');
        Route::delete('packages/{package}/variants/{variant}', [\App\Http\Controllers\Admin\PackageVariantController::class, 'destroy'])->name('admin.packages.variants.destroy');
        Route::post('packages/{package}/variants/{variant}/upload-photos', [\App\Http\Controllers\Admin\PackageVariantController::class, 'uploadPhotos'])->name('admin.packages.variants.upload-photos');
        Route::delete('packages/{package}/variants/{variant}/hotel-photos/{photo}', [\App\Http\Controllers\Admin\PackageVariantController::class, 'deleteHotelPhoto'])->name('admin.packages.variants.hotel-photos.destroy');

        // ── Master Data: Hotel ──
        Route::resource('hotels', \App\Http\Controllers\Admin\HotelController::class)->names('admin.hotels')->except(['show']);
        Route::get('api/hotels/search', [\App\Http\Controllers\Admin\HotelController::class, 'search'])->name('admin.api.hotels.search');

        // ── Master Data: Maskapai ──
        Route::resource('airlines', \App\Http\Controllers\Admin\AirlineController::class)->names('admin.airlines')->except(['show']);
        Route::get('api/airlines/search', [\App\Http\Controllers\Admin\AirlineController::class, 'search'])->name('admin.api.airlines.search');

        // Manajemen Jamaah — Sumber data: registration_members (SELURUH jamaah termasuk tanpa akun)
        Route::get('/jamaah', [\App\Http\Controllers\Admin\JamaahController::class, 'index'])->name('admin.jamaah.index');

        // Manajemen Akun Jamaah (legacy — tetap tersedia untuk keperluan manajemen akun/reset password)
        Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('admin.users.index');
        Route::get('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'show'])->name('admin.users.show');
        Route::delete('/users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroy'])->name('admin.users.destroy');
        Route::get('/members/{member}/documents/{type}/preview', [\App\Http\Controllers\Admin\UserController::class, 'viewDocument'])->name('admin.members.documents.preview');

        // ── Kelola Akun Admin & Agen ──
        Route::get('/admin-users', [\App\Http\Controllers\Admin\UserController::class, 'adminIndex'])->name('admin.admin-users.index');
        Route::get('/admin-users/create', [\App\Http\Controllers\Admin\UserController::class, 'createAdmin'])->name('admin.admin-users.create');
        Route::post('/admin-users', [\App\Http\Controllers\Admin\UserController::class, 'storeAdmin'])->name('admin.admin-users.store');
        Route::patch('/agents/{user}/validation', [\App\Http\Controllers\Admin\UserController::class, 'validateAgent'])->name('admin.agents.validate');
        Route::patch('/admin-users/{user}/toggle-active', [\App\Http\Controllers\Admin\UserController::class, 'toggleActiveAdmin'])->name('admin.admin-users.toggle-active');
        Route::delete('/admin-users/{user}', [\App\Http\Controllers\Admin\UserController::class, 'destroyAdmin'])->name('admin.admin-users.destroy');

        // PRD Section 6.6: Verifikasi Dokumen & Pendaftaran
        Route::get('/registrations', [\App\Http\Controllers\Admin\RegistrationController::class, 'index'])->name('admin.registrations.index');
        Route::get('/registrations/{registration}', [\App\Http\Controllers\Admin\RegistrationController::class, 'show'])->name('admin.registrations.show');
        Route::post('/members/{member}/verify', [\App\Http\Controllers\Admin\RegistrationController::class, 'verifyMember'])->name('admin.members.verify');
        Route::post('/members/{member}/seat', [\App\Http\Controllers\Admin\RegistrationController::class, 'updateMemberSeat'])->name('admin.members.seat.update');
        Route::post('/members/{member}/documents', [\App\Http\Controllers\Admin\RegistrationController::class, 'updateMemberDocument'])->name('admin.members.documents.update');
        Route::delete('/members/{member}/documents/{documentType}', [\App\Http\Controllers\Admin\RegistrationController::class, 'deleteMemberDocument'])->name('admin.members.documents.delete');
        Route::post('/jamaah-documents/{document}/verify', [\App\Http\Controllers\Admin\RegistrationController::class, 'verifyDepartureDocument'])->name('admin.documents.verify');
        Route::post('/registrations/{registration}/complete', [\App\Http\Controllers\Admin\RegistrationController::class, 'markCompleted'])->name('admin.registrations.complete');
        Route::post('/departures/{package}/complete', [\App\Http\Controllers\Admin\RegistrationController::class, 'completeDeparture'])->name('admin.departures.complete');
        Route::post('/packages/{package}/complete-participants', [\App\Http\Controllers\Admin\RegistrationController::class, 'completeDeparture'])->name('admin.packages.complete-participants');
        Route::get('/departures/{package}', function(\App\Models\Package $package) {
            return redirect()->route('admin.packages.show', $package);
        })->name('admin.departures.show');

        // PRD Section 6.7: Verifikasi & Pencatatan Pembayaran
        Route::get('/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'index'])->name('admin.payments.index');
        Route::post('/payments/{payment}/verify', [\App\Http\Controllers\Admin\PaymentController::class, 'verify'])->name('admin.payments.verify');
        Route::post('/registrations/{registration}/payments', [\App\Http\Controllers\Admin\PaymentController::class, 'storePayment'])->name('admin.registrations.payments.store');

        // PRD Section 6.10: Validasi Pembatalan Jamaah
        Route::get('/cancellations', [\App\Http\Controllers\Admin\CancellationController::class, 'index'])->name('admin.cancellations.index');
        Route::post('/cancellations/{cancellation}/verify', [\App\Http\Controllers\Admin\CancellationController::class, 'verify'])->name('admin.cancellations.verify');


        // ── Galeri Media (Foto & Video) ──
        Route::resource('galleries', \App\Http\Controllers\Admin\GalleryController::class)->names('admin.galleries');

        // ── Laporan & Rekapitulasi Eksekutif (7 Modul Laporan Terpadu) ──
        Route::prefix('reports')->name('admin.reports.')->group(function () {
            // Halaman Utama Laporan (Multi-Tab: pendaftaran, data-jamaah, pembayaran, dokumen, kesiapan, manifest, rekapitulasi)
            Route::get('/', [\App\Http\Controllers\Admin\ReportController::class, 'index'])->name('index');

            // Export endpoints 7 Jenis Laporan (PDF / CSV)
            Route::get('/pendaftaran-jamaah/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportPendaftaranJamaah'])->name('pendaftaran-jamaah.export');
            Route::get('/pendaftaran/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportPendaftaran'])->name('pendaftaran.export');
            Route::get('/data-jamaah/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportDataJamaah'])->name('data-jamaah.export');
            Route::get('/berkas-kesiapan/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportBerkasKesiapan'])->name('berkas-kesiapan.export');
            Route::get('/pembayaran/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportPembayaran'])->name('pembayaran.export');
            Route::get('/dokumen/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportDokumen'])->name('dokumen.export');
            Route::get('/kesiapan/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportKesiapan'])->name('kesiapan.export');
            Route::get('/manifest/category/{category}/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportManifestCategory'])
                ->whereIn('category', ['maskapai', 'hotel', 'visa'])
                ->name('manifest.category.export');
            Route::get('/manifest/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportManifest'])->name('manifest.export');
            Route::get('/rekapitulasi/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportRekapitulasi'])->name('rekapitulasi.export');

            // Redirect alias kompatibilitas URL lama
            Route::get('/jamaah', fn(\Illuminate\Http\Request $r) => redirect()->route('admin.reports.index', array_merge(['tab' => 'pendaftaran'], $r->all())))->name('jamaah');
            Route::get('/payments', fn(\Illuminate\Http\Request $r) => redirect()->route('admin.reports.index', array_merge(['tab' => 'pembayaran'], $r->all())))->name('payments');
            Route::get('/receivables', fn(\Illuminate\Http\Request $r) => redirect()->route('admin.reports.index', array_merge(['tab' => 'pembayaran'], $r->all())))->name('receivables');
            Route::get('/departures', fn(\Illuminate\Http\Request $r) => redirect()->route('admin.reports.index', array_merge(['tab' => 'manifest'], $r->all())))->name('departures');

            // Alias export lama untuk kompatibilitas
            Route::get('/jamaah/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportPendaftaran'])->name('jamaah.export');
            Route::get('/payments/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportPembayaran'])->name('payments.export');
            Route::get('/receivables/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportPembayaran'])->name('receivables.export');
            Route::get('/departures/export/{format?}', [\App\Http\Controllers\Admin\ReportController::class, 'exportManifest'])->name('departures.export');
        });

        // ── Pengaturan Sistem ──
        Route::get('/settings', [\App\Http\Controllers\Admin\SystemSettingController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [\App\Http\Controllers\Admin\SystemSettingController::class, 'update'])->name('admin.settings.update');
        Route::get('/audit-log', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('admin.audit-logs.index');

        // Developer Tools: Generate Data Dummy (khusus admin)
        Route::prefix('developer-tools/dummy-data')->name('admin.dummy-data.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\DummyDataController::class, 'index'])->name('index');
            Route::post('/packages', [\App\Http\Controllers\Admin\DummyDataController::class, 'generatePackages'])->name('packages.generate');
            Route::post('/jamaah', [\App\Http\Controllers\Admin\DummyDataController::class, 'generateJamaah'])->name('jamaah.generate');
            Route::delete('/packages', [\App\Http\Controllers\Admin\DummyDataController::class, 'destroyPackages'])->name('packages.destroy');
            Route::delete('/jamaah', [\App\Http\Controllers\Admin\DummyDataController::class, 'destroyJamaah'])->name('jamaah.destroy');
            Route::delete('/all', [\App\Http\Controllers\Admin\DummyDataController::class, 'destroyAll'])->name('all.destroy');
        });

        // ── Pengaturan Akun Admin & Super Admin ──
        Route::get('/pengaturan-akun', [\App\Http\Controllers\AccountSettingController::class, 'index'])->name('admin.account-settings.index');
        Route::put('/pengaturan-akun/profil', [\App\Http\Controllers\AccountSettingController::class, 'updateProfile'])->name('admin.account-settings.update-profile');
        Route::put('/pengaturan-akun/email', [\App\Http\Controllers\AccountSettingController::class, 'updateEmail'])->name('admin.account-settings.update-email');
        Route::put('/pengaturan-akun/password', [\App\Http\Controllers\AccountSettingController::class, 'updatePassword'])->name('admin.account-settings.update-password');
        Route::post('/pengaturan-akun/photo', [\App\Http\Controllers\AccountSettingController::class, 'updatePhoto'])->name('admin.account-settings.update-photo');
        Route::delete('/pengaturan-akun/photo', [\App\Http\Controllers\AccountSettingController::class, 'deletePhoto'])->name('admin.account-settings.delete-photo');
    });

    // ═══════════════════════════════════════════════════════
    // Pendaftaran Manual Admin
    // ═══════════════════════════════════════════════════════
    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/pendaftaran-manual', [ManualRegistrationController::class, 'create'])->name('admin.manual-registration.create');
        Route::post('/pendaftaran-manual', [ManualRegistrationController::class, 'store'])->name('admin.manual-registration.store');
    });

});

// ═══════════════════════════════════════════════════════
// Area Agen (Protected: role agen, separate from /admin)
// ═══════════════════════════════════════════════════════
Route::middleware(['auth', 'agen'])->prefix('agen')->name('agen.')->group(function () {
    Route::get('/bookings', [AgenBookingController::class, 'index'])->name('bookings.index');
    Route::get('/bookings/{registration}', [AgenBookingController::class, 'show'])->name('bookings.show');
    Route::post('/bookings/{registration}/cancel', [AgenBookingController::class, 'requestCancellation'])->name('bookings.cancel');
    Route::get('/bookings/{registration}/pembayaran', [\App\Http\Controllers\Agen\AgenPaymentController::class, 'create'])->name('bookings.payment.create');
    Route::post('/bookings/{registration}/pembayaran', [\App\Http\Controllers\Agen\AgenPaymentController::class, 'store'])->name('bookings.payment.store');
    Route::post('/members/{member}/documents/{documentType}', [AgenBookingController::class, 'uploadDocument'])->name('members.documents.upload');
    Route::post('/members/{member}/update-has-ktp', [AgenBookingController::class, 'updateHasKtp'])->name('members.update-has-ktp');

    // Pendaftaran baru milik Agen memakai alur UI dan URL Agen.
    Route::get('/pendaftaran-manual', [ManualRegistrationController::class, 'create'])->name('manual-registration.create');
    Route::post('/pendaftaran-manual', [ManualRegistrationController::class, 'store'])->name('manual-registration.store');

    // Pengaturan Akun Agen
    Route::get('/pengaturan-akun', [\App\Http\Controllers\Agen\AccountSettingController::class, 'index'])->name('account-settings.index');
    Route::put('/pengaturan-akun/profil', [\App\Http\Controllers\Agen\AccountSettingController::class, 'updateProfile'])->name('account-settings.update-profile');
    Route::put('/pengaturan-akun/email', [\App\Http\Controllers\Agen\AccountSettingController::class, 'updateEmail'])->name('account-settings.update-email');
    Route::put('/pengaturan-akun/password', [\App\Http\Controllers\Agen\AccountSettingController::class, 'updatePassword'])->name('account-settings.update-password');
    Route::post('/pengaturan-akun/photo', [\App\Http\Controllers\Agen\AccountSettingController::class, 'updatePhoto'])->name('account-settings.update-photo');
    Route::delete('/pengaturan-akun/photo', [\App\Http\Controllers\Agen\AccountSettingController::class, 'deletePhoto'])->name('account-settings.delete-photo');
});

// URL Agen versi lama tetap menuju area Agen yang baru.
Route::get('/admin/agen/{path?}', function (\Illuminate\Http\Request $request, ?string $path = null) {
    $target = $path ? '/agen/' . ltrim($path, '/') : '/agen/bookings';
    $query = $request->getQueryString();

    return redirect()->to($target . ($query ? '?' . $query : ''), 301);
})->middleware(['auth', 'agen'])->where('path', '.*');

// ═══════════════════════════════════════════════════════
// Dokumen Resmi (Invoice & Kwitansi) — Auth Protected
// ═══════════════════════════════════════════════════════
Route::middleware('auth')->group(function () {
    // Unified endpoint upload dokumen & sinkronisasi status KTP (bisa digunakan bersama oleh Jamaah & Agen)
    Route::post('/members/{member}/documents/{documentType}', [\App\Http\Controllers\DocumentUploadController::class, 'upload'])->name('members.documents.upload');
    Route::post('/members/{member}/update-has-ktp', [\App\Http\Controllers\DocumentUploadController::class, 'updateHasKtp'])->name('members.update-has-ktp');

    Route::get('/documents/invoice/{registration}', [\App\Http\Controllers\DocumentController::class, 'invoice'])->name('documents.invoice');
    Route::get('/documents/invoice/{registration}/download', [\App\Http\Controllers\DocumentController::class, 'downloadInvoice'])->name('documents.invoice.download');
    Route::get('/documents/invoice/{registration}/pdf', [\App\Http\Controllers\DocumentController::class, 'downloadInvoicePdf'])->name('documents.invoice.pdf');
    Route::get('/documents/receipt/{payment}', [\App\Http\Controllers\DocumentController::class, 'receipt'])->name('documents.receipt');
    Route::get('/documents/receipt/{payment}/download', [\App\Http\Controllers\DocumentController::class, 'downloadReceipt'])->name('documents.receipt.download');
    Route::get('/documents/receipt/{payment}/pdf', [\App\Http\Controllers\DocumentController::class, 'downloadReceiptPdf'])->name('documents.receipt.pdf');
    Route::get('/documents/file/{document}', [\App\Http\Controllers\DocumentController::class, 'viewJamaahDocument'])->name('documents.file.show');
    Route::get('/documents/member-file/{member}/{type}', [\App\Http\Controllers\DocumentController::class, 'viewMemberDocument'])->name('documents.member-file.show');
});
