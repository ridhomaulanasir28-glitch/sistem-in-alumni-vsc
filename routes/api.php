<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\AuthController;
use App\Http\Controllers\Api\Admin\MajorController;// <<-- PASTIKAN INI DIIMPOR!
use App\Livewire\Admin\Batches\BatchList; 
use App\Livewire\Admin\Alumni\AlumniList;
// Pastikan juga mengimpor controller admin lain yang akan Anda gunakan
// use App\Http\Controllers\Api\Admin\BatchController;
// use App\Http\Controllers\Api\Admin\AlumniController;
// ... dll.

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Public routes (tidak memerlukan autentikasi)
Route::post('/login', [AuthController::class, 'login']);

// Routes yang memerlukan autentikasi Sanctum
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', [AuthController::class, 'user']);

    // Rute untuk manajemen akun oleh user sendiri (admin atau alumni)
    Route::post('/user/password', [AuthController::class, 'updatePassword']);
    Route::post('/user/profile', [AuthController::class, 'updateProfile']);

    // ---- Area untuk Rute Admin ----
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // ... other admin routes ... (misalnya jika ada dashboard API admin atau pengaturan lain)

        // Rute untuk CRUD Majors
        Route::apiResource('majors', MajorController::class);
        // ... other admin routes ...
        Route::apiResource('batches', BatchController::class);
        // ... other admin routes ...
        Route::apiResource('alumni', AlumniController::class);
        

        // ... Akan ditambahkan rute admin lain di sini nantinya (Batches, Alumni, Jobs, News, Events, Forums, Surveys)
        // Contoh:
        // Route::apiResource('batches', BatchController::class);
        //existing admin routes ...
        Route::get('/batches', BatchList::class)->name('batches');
        // ... existing admin routes ...
        Route::get('/alumni', AlumniList::class)->name('alumni');
        // Route::apiResource('alumni', AlumniController::class);
    });

    // ---- Area untuk Rute Alumni ----
    Route::middleware('alumni')->prefix('alumni')->name('alumni.')->group(function () {
        // Rute untuk manajemen profil alumni oleh alumni sendiri
        Route::prefix('profile')->name('profile.')->group(function () {
           Route::get('/', [ProfileController::class, 'show']);
    Route::post('/', [ProfileController::class, 'update']); // Use POST for file uploads
    Route::post('/password', [ProfileController::class, 'updatePassword']);
        });

        // Public / Alumni view for Jobs
Route::get('jobs', [ApiJobController::class, 'index']);
Route::get('jobs/{job}', [ApiJobController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
    // ... existing auth routes

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // ... other admin resources
        Route::apiResource('jobs', AdminJobController::class); // Admin CRUD for jobs
    });

    Route::middleware('alumni')->prefix('alumni')->name('alumni.')->group(function () {
        // Alumni specific routes (e.g., event registrations)
    });

    // ... existing routes ...

// Alumni Event Registration
Route::middleware('auth:sanctum')->group(function () {
    Route::middleware('alumni')->prefix('alumni')->name('alumni.')->group(function () {
        // ... alumni profile routes
        Route::get('events/my-registrations', [EventRegistrationController::class, 'index']);
        Route::post('events/{event}/register', [EventRegistrationController::class, 'store']);
        Route::delete('events/{event}/unregister', [EventRegistrationController::class, 'destroy']);
    });

    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        // ... admin event CRUD
        Route::apiResource('events', AdminEventController::class); // Assuming you've made AdminEventController

        // Admin Management of Event Registrations
        Route::prefix('events/{event}/registrations')->name('events.registrations.')->group(function () {
            Route::get('/', [EventRegistrationManagementController::class, 'index']);
            Route::get('/{registration}', [EventRegistrationManagementController::class, 'show']);
            Route::put('/{registration}', [EventRegistrationManagementController::class, 'update']);
            Route::delete('/{registration}', [EventRegistrationManagementController::class, 'destroy']);
        });
    });
});
});

        // ... Akan ditambahkan rute alumni lain di sini nantinya (lihat Jobs, News, Events, Forum, isi Survey)
    });
});