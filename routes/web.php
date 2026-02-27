<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Models\Biodata;
use App\Models\Project;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\BiodataController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\DashboardController;

// Halaman Home (Publik)
Route::get('/', function () {
    $biodata = Biodata::first();
    $projects = Project::all();
    return view('home', compact('biodata', 'projects'));
})->name('home');

// Login
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [AuthController::class, 'login'])->name('login.process');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Area Admin (Harus Login)
Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Biodata
    Route::get('/biodata', [BiodataController::class, 'show'])->name('biodata.show');
    Route::get('/biodata/edit', [BiodataController::class, 'edit'])->name('biodata.edit');
    Route::put('/biodata/update/{id}', [BiodataController::class, 'update'])->name('biodata.update');

    // Project (tanpa route show)
    Route::resource('project', ProjectController::class)->except(['show']);

    // Profile Admin
    Route::get('/profile', function () {
        $user = Auth::user();
        return view('admin.profile.show', compact('user'));
    })->name('profile.show');
});
