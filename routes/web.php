<?php

use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CitaController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::resource('citas', CitaController::class)->except(['create', 'store'])->middleware('auth');
Route::get('/agendar', [CitaController::class, 'create'])->name('citas.create');
Route::post('/citas', [CitaController::class, 'store'])->name('citas.store');
Route::get('/calendario', [CitaController::class, 'calendario'])->middleware('auth')->name('citas.calendario');
Route::get('/calendario/eventos', [CitaController::class, 'eventos'])->middleware('auth')->name('citas.eventos');

Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [CitaController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::resource('admin/users', UserController::class)->except(['show'])->names('admin.users');
});

require __DIR__.'/auth.php';
