<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\MemberController; // <-- Add this
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GymClassController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\AttendanceController;

Route::resource('attendances', AttendanceController::class);
// Show user profile
Route::get('/profile', function () {
    return view('profile.show');
})->name('profile.show')->middleware('auth');



Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Show user profile
Route::get('/profile', function () {
    return view('profile.show');
})->name('profile.show')->middleware('auth');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('members', MemberController::class);
    Route::resource('classes', GymClassController::class);
    Route::resource('payments', PaymentController::class);
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
});

Route::resource('members', MemberController::class);


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');
// Resource route for members
// routes/web.php



Route::resource('classes', GymClassController::class);


Route::resource('payments', PaymentController::class);


Route::get('reports', [ReportController::class, 'index'])->name('reports.index');





require __DIR__.'/auth.php';
