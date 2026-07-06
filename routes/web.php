<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TaskController;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\DashboardController;

// Halaman utama sekarang langsung memuat Dashboard (Guest atau Terautentikasi)
Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

// Redirect jika ada sisa rujukan ke rute /dashboard lama
Route::get('/dashboard', function () {
    return redirect()->route('dashboard');
});

// Grup Proteksi Auth Login
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Rute CRUD Utama TaskVault
    Route::resource('tasks', TaskController::class);

    // Rute Notifikasi Deadline
    Route::post('/notifications/{id}/read', [DashboardController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [DashboardController::class, 'markAllAsRead'])->name('notifications.read_all');
});

require __DIR__.'/auth.php';