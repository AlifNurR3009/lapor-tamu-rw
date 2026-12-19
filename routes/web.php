<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ResidentController;
use App\Http\Controllers\SecurityController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Quick Approval Link dari WhatsApp Admin RW
Route::get('/quick-verify/{token}', [AdminController::class, 'quickVerify'])->name('quick.verify');

// Role: Resident (Warga)
Route::middleware(['auth', 'role:Resident'])->prefix('resident')->name('resident.')->group(function () {
    Route::get('/report/create', [ResidentController::class, 'create'])->name('report.create');
    Route::post('/report', [ResidentController::class, 'store'])->name('report.store');
    Route::get('/history', [ResidentController::class, 'history'])->name('history');
});

// Role: Admin (Pengurus RT/RW)
Route::middleware(['auth', 'role:Admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::post('/guests/{id}/status', [AdminController::class, 'updateStatus'])->name('guests.status');
    Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
    Route::post('/test-broadcast', [AdminController::class, 'testBroadcast'])->name('test.broadcast');
});

// Role: Security (Satpam Gerbang Utama)
Route::middleware(['auth', 'role:Security'])->prefix('security')->name('security.')->group(function () {
    Route::get('/dashboard', [SecurityController::class, 'dashboard'])->name('dashboard');
    Route::post('/verify-token', [SecurityController::class, 'verifyToken'])->name('verify.token');
    Route::get('/export-excel', [SecurityController::class, 'exportExcel'])->name('export.excel');
});