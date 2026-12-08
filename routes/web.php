<?php
use App\Http\Controllers\AkademikController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PengaturanController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isStaff()
        ? redirect()->route('dashboard')
        : redirect()->route('mahasiswa.nilai.index');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfile'])->name('pengaturan.profile.update');
    Route::put('/pengaturan/password', [PengaturanController::class, 'updatePassword'])->name('pengaturan.password.update');

    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllRead'])->name('notifications.read-all');

    Route::middleware('role:admin,staff')->prefix('staf')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/profil', [PengaturanController::class, 'index'])->name('staff.profile.show');

        Route::get('/data-mahasiswa', [MahasiswaController::class, 'index'])->name('mahasiswa.index');
        Route::get('/data-mahasiswa/create', [MahasiswaController::class, 'create'])->name('mahasiswa.create');
        Route::post('/data-mahasiswa', [MahasiswaController::class, 'store'])->name('mahasiswa.store');
        Route::get('/data-mahasiswa/{mahasiswa}', [MahasiswaController::class, 'show'])->name('mahasiswa.show');
        Route::get('/data-mahasiswa/{mahasiswa}/edit', [MahasiswaController::class, 'edit'])->name('mahasiswa.edit');
        Route::put('/data-mahasiswa/{mahasiswa}', [MahasiswaController::class, 'update'])->name('mahasiswa.update');
        Route::delete('/data-mahasiswa/{mahasiswa}', [MahasiswaController::class, 'destroy'])->name('mahasiswa.destroy');

        Route::get('/nilai', [AkademikController::class, 'index'])->name('akademik.index');
        Route::get('/nilai/create', [AkademikController::class, 'create'])->name('akademik.create');
        Route::post('/nilai', [AkademikController::class, 'store'])->name('akademik.store');
        Route::get('/nilai/{akademik}/edit', [AkademikController::class, 'edit'])->name('akademik.edit');
        Route::put('/nilai/{akademik}', [AkademikController::class, 'update'])->name('akademik.update');
        Route::delete('/nilai/{akademik}', [AkademikController::class, 'destroy'])->name('akademik.destroy');
    });

    Route::middleware('role:user')->prefix('mahasiswa')->group(function () {
        Route::get('/nilai', [AkademikController::class, 'mahasiswaIndex'])->name('mahasiswa.nilai.index');
        Route::get('/profil', [PengaturanController::class, 'index'])->name('mahasiswa.profile.show');

        });
});
