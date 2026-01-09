<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\FacilityController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AdminCompanyController;
use App\Http\Controllers\DashboardController;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
    
    
    
    Route::post('/reservations', [ReservationController::class, 'store'])->name('reservations.store');
    Route::delete('/reservations/{reservation}', [ReservationController::class, 'destroy'])->name('reservations.destroy');
    
    Route::middleware('auth')->group(function () {
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
        Route::get('/facilities', [FacilityController::class, 'index'])->name('facilities.index');
        Route::get('/facilities/{facility}', [FacilityController::class, 'show'])->name('facilities.show');
    });
    
    // ▼ 管理者専用エリア
    Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/reservations/csv', [\App\Http\Controllers\DashboardController::class, 'downloadCsv'])->name('reservations.csv');
    Route::get('/facilities/create', [FacilityController::class, 'create'])->name('facilities.create');
    Route::post('/facilities', [FacilityController::class, 'store'])->name('facilities.store');

    Route::get('/users/create', [AdminUserController::class, 'create'])->name('users.create');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    
    // 施設管理
    Route::get('/facilities/manage', [FacilityController::class, 'manage'])->name('facilities.manage'); // 検索・一覧
    Route::delete('/facilities/{facility}', [FacilityController::class, 'destroy'])->name('facilities.destroy'); // 削除処理
    Route::get('/facilities/{facility}/edit', [FacilityController::class, 'edit'])->name('facilities.edit'); // 編集画面
    Route::put('/facilities/{facility}', [FacilityController::class, 'update'])->name('facilities.update'); // 更新処理
    
    // ユーザー管理
    Route::get('/users/manage', [AdminUserController::class, 'manage'])->name('users.manage'); // 検索・一覧
    Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])->name('users.edit'); // 編集画面
    Route::put('/users/{user}', [AdminUserController::class, 'update'])->name('users.update'); // 更新処理
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy'); // 削除処理

    Route::get('/companies/manage', [AdminCompanyController::class, 'manage'])->name('companies.manage');
    Route::get('/companies/create', [AdminCompanyController::class, 'create'])->name('companies.create');
    Route::post('/companies', [AdminCompanyController::class, 'store'])->name('companies.store');
    Route::get('/companies/{company}/edit', [AdminCompanyController::class, 'edit'])->name('companies.edit');
    Route::put('/companies/{company}', [AdminCompanyController::class, 'update'])->name('companies.update');
    Route::delete('/companies/{company}', [AdminCompanyController::class, 'destroy'])->name('companies.destroy');


});





require __DIR__ . '/auth.php';
