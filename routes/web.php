<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\CertificationController;
use App\Http\Controllers\CalendarController;
use App\Http\Controllers\TrainingController;
use App\Http\Controllers\UploadController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;

// -------------------------------------------------------
// Root: redirect ke login atau dashboard
// -------------------------------------------------------
Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// -------------------------------------------------------
// GET LOGOUT — simple, tidak butuh form POST
// Ini solusi paling reliable untuk semua kasus
// -------------------------------------------------------
Route::get('/do-logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect()->route('login')->with('success', 'Anda telah berhasil keluar.');
})->name('logout.get');

// -------------------------------------------------------
// POST LOGOUT (standard Laravel, tetap disimpan)
// -------------------------------------------------------
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// -------------------------------------------------------
// Guest Routes
// -------------------------------------------------------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// -------------------------------------------------------
// Authenticated Routes
// -------------------------------------------------------
Route::middleware(['auth'])->group(function () {

    // Dashboard — satu route, controller handle role
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile (semua user)
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Karyawan
    Route::get('/sertifikasi-saya', [CertificationController::class, 'myCertifications'])->name('certifications.my');
    Route::get('/kalender-saya', [CalendarController::class, 'myCalendar'])->name('calendar.my');
    Route::get('/diklat-saya', [TrainingController::class, 'myTraining'])->name('training.my');

    // Calendar API
    Route::get('/kalender/data', [CalendarController::class, 'getEvents'])->name('calendar.events');
    Route::get('/kalender/tanggal/{date}', [CalendarController::class, 'getByDate'])->name('calendar.by-date');

    // -------------------------------------------------------
    // HRD Admin Only
    // -------------------------------------------------------
    Route::middleware(['role:hrd_admin'])->group(function () {

        Route::get('/dashboard/stats', [DashboardController::class, 'stats'])->name('dashboard.stats');

        // Karyawan CRUD
        Route::get('/karyawan', [EmployeeController::class, 'index'])->name('employees.index');
        Route::post('/karyawan', [EmployeeController::class, 'store'])->name('employees.store');
        Route::get('/karyawan/{id}', [EmployeeController::class, 'show'])->name('employees.show');
        Route::put('/karyawan/{id}', [EmployeeController::class, 'update'])->name('employees.update');
        Route::delete('/karyawan/{id}', [EmployeeController::class, 'destroy'])->name('employees.destroy');
        Route::patch('/karyawan/{id}/toggle-status', [EmployeeController::class, 'toggleStatus'])->name('employees.toggle-status');

        // Sertifikasi
        Route::get('/sertifikasi', [CertificationController::class, 'index'])->name('certifications.index');
        Route::post('/sertifikasi', [CertificationController::class, 'store'])->name('certifications.store');
        Route::get('/sertifikasi/export/csv', [CertificationController::class, 'exportCsv'])->name('certifications.export');
        Route::get('/sertifikasi/{id}', [CertificationController::class, 'show'])->name('certifications.show');
        Route::put('/sertifikasi/{id}', [CertificationController::class, 'update'])->name('certifications.update');
        Route::delete('/sertifikasi/{id}', [CertificationController::class, 'destroy'])->name('certifications.destroy');
        Route::get('/sertifikasi/{id}/download', [CertificationController::class, 'download'])->name('certifications.download');

        // Kalender
        Route::get('/kalender', [CalendarController::class, 'index'])->name('calendar.index');

        // Diklat
        Route::get('/diklat', [TrainingController::class, 'index'])->name('training.index');
        Route::get('/diklat/{userId}', [TrainingController::class, 'show'])->name('training.show');
        Route::post('/diklat', [TrainingController::class, 'store'])->name('training.store');
        Route::put('/diklat/{id}', [TrainingController::class, 'update'])->name('training.update');
        Route::delete('/diklat/{id}', [TrainingController::class, 'destroy'])->name('training.destroy');

        // Upload
        Route::get('/upload', [UploadController::class, 'index'])->name('upload.index');
        Route::post('/upload/single', [UploadController::class, 'uploadSingle'])->name('upload.single');
        Route::post('/upload/bulk', [UploadController::class, 'uploadBulk'])->name('upload.bulk');
        Route::get('/upload/template', [UploadController::class, 'downloadTemplate'])->name('upload.template');

        // Laporan
        Route::get('/laporan', [ReportController::class, 'index'])->name('report.index');
        Route::get('/laporan/export', [ReportController::class, 'export'])->name('report.export');

        // Notifikasi
        Route::get('/notifikasi/pengaturan', [ProfileController::class, 'notificationSettings'])->name('notification.settings');
        Route::put('/notifikasi/pengaturan', [ProfileController::class, 'updateNotificationSettings'])->name('notification.settings.update');
    });
});
