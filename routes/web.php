<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

// Halaman Beranda Feed (publik)
Route::get('/', [ReportController::class, 'index'])->name('home');

// Redirect otomatis setelah login/register sesuai role
Route::get('/dashboard', function () {
    if (auth()->user()->role === 'admin') {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('home');
})->middleware(['auth'])->name('dashboard');

// Halaman yang wajib login (Mahasiswa & Admin)
Route::middleware('auth')->group(function () {
    Route::get('/lapor', [ReportController::class, 'create'])->name('reports.create');
    Route::post('/lapor', [ReportController::class, 'store'])->name('reports.store');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Halaman khusus Admin / Satpam
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/dashboard', [ReportController::class, 'adminDashboard'])->name('admin.dashboard');
    Route::patch('/admin/reports/{report}/status', [ReportController::class, 'updateStatus'])->name('admin.reports.status');
    Route::get('/admin/export-pdf', [ReportController::class, 'exportPdf'])->name('admin.export.pdf');
});

require __DIR__.'/auth.php';