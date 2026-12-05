<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Pré-visualização temporária
|--------------------------------------------------------------------------
|
| O login já usa o guard de sessão nativo. As restantes telas de autenticação
| continuam a ser prévias visuais até os respectivos POST serem implementados.
|
*/

Route::view('/', 'home')->name('home');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::view('/register', 'auth.register')->name('register');
    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');

    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request('email', 'voce@exemplo.com'),
        ]);
    })->name('password.reset');
});

Route::view('/dashboard', 'preview.dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::post('/logout', LogoutController::class)
    ->middleware('auth')
    ->name('logout');

Route::get('/preview/403', fn () => abort(403))->name('preview.403');
Route::get('/preview/404', fn () => abort(404))->name('preview.404');
Route::get('/preview/410', fn () => abort(410))->name('preview.410');
Route::get('/preview/500', fn () => response()->view('errors.500', [], 500))->name('preview.500');
