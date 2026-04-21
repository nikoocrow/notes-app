<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);

    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])->name('password.email');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');

    // Notes (placeholder views until NoteController is built)
    Route::get('/notes', fn() => view('notes.index'))->name('notes.index');
    Route::get('/notes/create', fn() => view('notes.create'))->name('notes.create');
    Route::get('/shared-with-me', fn() => view('shared.index'))->name('shared.index');
    Route::get('/notes/{id}', fn() => view('notes.show'))->name('notes.show');
    Route::get('/notes/{id}/edit', fn() => view('notes.edit'))->name('notes.edit');
});
