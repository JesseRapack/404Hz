<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProfileController;

// Redireciona root para login ou home
Route::get('/', function() {
    return redirect()->route(auth()->check() ? 'home' : 'login');
});

// Login e registro
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// CRUD perfil (autenticado)
// CRUD perfil (autenticado)
Route::middleware('auth')->group(function() {
    Route::get('/home', function() { return view('layouts.home'); })->name('home');
    
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit'); // <-- aqui
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

