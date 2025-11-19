<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth; // <--- Wajib ada untuk logika Auth::user()
use App\Livewire\Admin\Majors\MajorList;
use App\Http\Middleware\EnsureUserIsAdmin; // <--- Import Middleware Admin yang tadi dibuat

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

/**
 * ------------------------------------------------------------------------
 * RUTE UTAMA DASHBOARD (PENGALIHAN)
 * ------------------------------------------------------------------------
 * Rute ini akan mengecek tipe user saat login, lalu melemparnya
 * ke halaman dashboard yang sesuai (Admin atau Alumni).
 */
Route::get('/dashboard', function () {
    $user = Auth::user();

    if ($user->isAdmin()) {
        return redirect()->route('admin.dashboard');
    } 
    
    if ($user->isAlumni()) {
        return redirect()->route('alumni.dashboard');
    }

    // Jika user biasa / tidak punya role khusus (Fallback)
    return view('dashboard'); 
})->middleware(['auth', 'verified'])->name('dashboard');


/**
 * ------------------------------------------------------------------------
 * RUTE KHUSUS ADMIN
 * ------------------------------------------------------------------------
 */
Route::middleware(['auth', EnsureUserIsAdmin::class]) // Menggunakan Class Middleware langsung
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        
        // Halaman Dashboard Admin
        Route::get('/dashboard', function () {
            return view('admin.dashboard'); // Pastikan file resources/views/admin/dashboard.blade.php ADA
        })->name('dashboard');

        // Halaman List Jurusan (Livewire)
        Route::get('/majors', MajorList::class)->name('majors');

        // Tambahkan route admin lainnya di sini...
    });


/**
 * ------------------------------------------------------------------------
 * RUTE KHUSUS ALUMNI
 * ------------------------------------------------------------------------
 * Catatan: Pastikan Anda sudah membuat Middleware 'alumni' atau ganti
 * logika middlewarenya jika belum ada.
 */
Route::middleware(['auth', 'verified']) // Saya hapus sementara 'alumni' jika belum dibuat
    ->prefix('alumni')
    ->name('alumni.')
    ->group(function () {
        
        // Halaman Dashboard Alumni
        Route::get('/dashboard', function () {
            // Cek manual jika middleware alumni belum dibuat
            if (!Auth::user()->isAlumni()) {
                abort(403, 'Khusus Alumni');
            }
            return view('alumni.dashboard'); // Pastikan file resources/views/alumni/dashboard.blade.php ADA
        })->name('dashboard');

    });


/**
 * ------------------------------------------------------------------------
 * RUTE PROFILE (BAWAAN BREEZE)
 * ------------------------------------------------------------------------
 */
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';