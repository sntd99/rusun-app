<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;

use App\Http\Controllers\Inventory\UnitController;
use App\Http\Controllers\Inventory\PenyewaController;
use App\Http\Controllers\Inventory\PendudukController;

use App\Http\Controllers\Billing\RentBillController;
use App\Http\Controllers\Billing\ElectricTokenController;

use App\Http\Controllers\Reports\MonthlyReportController;
use App\Http\Controllers\Reports\ElectricTokenReportController;

use App\Http\Controllers\UserManagement\UserController;
use App\Http\Controllers\System\ActivityLogController;

Route::get('/', fn () => redirect()->route('dashboard'));

// =======================
// GUEST (Belum Login)
// =======================
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
});

// =======================
// AUTH (Sudah Login)
// =======================
Route::middleware('auth')->group(function () {

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // =======================
    // DASHBOARD (Semua role)
    // view_only, admin, super_admin
    // =======================
    Route::middleware('role:view_only,admin,super_admin')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    });

    // =======================
    // ADMIN AREA (admin + super_admin)
    // =======================
    Route::middleware('role:admin,super_admin')->group(function () {

        // Inventory - Unit
        Route::resource('/units', UnitController::class);
        Route::get('/units-export', [UnitController::class, 'exportExcel'])->name('units.export');

        // Inventory - Penyewa
        Route::resource('/penyewas', PenyewaController::class);

        // Inventory - Penduduk
        Route::resource('/penduduks', PendudukController::class);

        // Billing - Rent Bills
        Route::resource('/rent-bills', RentBillController::class);
        Route::get('/rent-bills/{rent_bill}/invoice-pdf', [RentBillController::class, 'invoicePdf'])
            ->name('rent-bills.invoice-pdf');

        // Billing - Electric Tokens
        Route::resource('/electric-tokens', ElectricTokenController::class)->except(['show']);

        //laporan bulanan
         Route::get('/reports/monthly', [MonthlyReportController::class,'index'])
        ->name('reports.monthly');

    Route::post('/reports/monthly/pdf', [MonthlyReportController::class,'generatePdf'])
        ->name('reports.monthly.pdf');

        //laporan token listrik
        Route::get('/reports/electric-tokens', [ElectricTokenReportController::class, 'index'])
    ->name('reports.electric-tokens');

        Route::post('/reports/electric-tokens/pdf', [ElectricTokenReportController::class, 'generatePdf'])
    ->name('reports.electric-tokens.pdf');
    });

    // =======================
    // SUPER ADMIN AREA (nanti)
    // =======================
    Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::resource('/users', UserController::class)->except(['show']);
    });

Route::middleware(['auth', 'role:super_admin'])->group(function () {
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('activity-logs.index');
});

});
