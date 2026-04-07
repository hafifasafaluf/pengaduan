<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AspirationController;
use App\Http\Controllers\AdminController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [AuthController::class, 'dashboard'])->name('dashboard');
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    // Siswa Routes
    Route::middleware('role:siswa')->group(function () {
        Route::get('/aspirasi/create', [AspirationController::class, 'create'])->name('siswa.form-aspirasi');
        Route::post('/aspirasi', [AspirationController::class, 'store'])->name('siswa.store-aspirasi');
        Route::get('/aspirasi/{id}/edit', [AspirationController::class, 'edit'])->name('siswa.edit-aspirasi');
        Route::put('/aspirasi/{id}', [AspirationController::class, 'update'])->name('siswa.update-aspirasi');
        Route::delete('/aspirasi/{id}', [AspirationController::class, 'destroy'])->name('siswa.delete-aspirasi');
        Route::get('/riwayat', [AspirationController::class, 'riwayat'])->name('siswa.riwayat');
        Route::get('/aspirasi/{id}', [AspirationController::class, 'detail'])->name('siswa.detail-aspirasi');
    });

    // Admin Routes
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::get('/aspirasi', [AdminController::class, 'aspirasi'])->name('admin.aspirasi');
        Route::patch('/aspirasi/{id}/status', [AdminController::class, 'updateStatus'])->name('admin.update-status');
        Route::get('/aspirasi/{id}/feedback', [AdminController::class, 'feedback'])->name('admin.feedback');
        Route::post('/aspirasi/{id}/feedback', [AdminController::class, 'storeFeedback'])->name('admin.store-feedback');
    });
});

