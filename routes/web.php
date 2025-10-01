<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Untuk testing tanpa auth middleware dulu
Route::get('/', [DashboardController::class, 'index'])->name('home');
Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::resource('/workshop', App\Http\Controllers\WorkshopController::class);
Route::get('/workshop/search', [App\Http\Controllers\WorkshopController::class, 'search'])->name('workshop.search');
Route::get('/workshop/create', [App\Http\Controllers\WorkshopController::class, 'create'])->name('workshop.create');
Route::get('/workshop/detail', [App\Http\Controllers\WorkshopController::class, 'detail'])->name('workshop.detail');
Route::get('/workshop/edit', [App\Http\Controllers\WorkshopController::class, 'edit'])->name('workshop.edit');
Route::get('/{workshop}/participants', [App\Http\Controllers\WorkshopController::class, 'participants'])->name('workshop.participants');
Route::get('/{workshop}/participants/export', [App\Http\Controllers\WorkshopController::class, 'exportParticipants'])->name('workshop.participants.export');
Route::post('/{workshop}/participants/import', [App\Http\Controllers\WorkshopController::class, 'importParticipants'])->name('workshop.participants.import');
Route::post('/{workshop}/participants/{user}/attendance', [App\Http\Controllers\WorkshopController::class, 'markAttendance'])->name('workshop.attendance');
    

// Dashboard routes dengan auth
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard-secure', [DashboardController::class, 'index'])->name('dashboard.secure');
    Route::post('/dashboard/filter', [DashboardController::class, 'filterData'])->name('dashboard.filter');
    
    // Workshop routes
    
    // Account management routes
    Route::get('/manajemen-akun', function () {
        return view('account.manage');
    })->name('account.manage');
    
    // Request routes
    Route::get('/request', function () {
        return view('request.index');
    })->name('request.index');
    
    // Profile routes
    Route::get('/profil', function () {
        return view('profile.index');
    })->name('profile.index');
});

// Auth routes
Route::post('/logout', function () {
    auth()->logout();
    return redirect('/login');
})->name('logout');