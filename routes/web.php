<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\LogoutController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\LinkController;
use App\Http\Controllers\RedirectController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Autenticação
|--------------------------------------------------------------------------
|
| Login, cadastro, recuperação e redefinição de senha usam o guard de sessão
| nativo. O dashboard e as rotas de links continuam protegidos por `auth`.
|
*/

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : view('home');
})->name('home');

Route::get('/r/{slug}', RedirectController::class)
    ->where('slug', '[0-9A-Za-z_-]{4,20}')
    ->name('links.redirect');

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::view('/register', 'auth.register')->name('register');
    Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

    Route::view('/forgot-password', 'auth.forgot-password')->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');

    Route::get('/reset-password/{token}', function (string $token) {
        return view('auth.reset-password', [
            'token' => $token,
            'email' => request('email', 'voce@exemplo.com'),
        ]);
    })->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'store'])->name('password.store');
});

Route::view('/dashboard', 'preview.dashboard')
    ->middleware('auth')
    ->name('dashboard');

Route::post('/links', [LinkController::class, 'store'])
    ->middleware('auth')
    ->name('links.store');

Route::patch('/links/{link}/monitoring', [LinkController::class, 'toggleMonitoring'])
    ->middleware('auth')
    ->name('links.monitoring');

Route::post('/logout', LogoutController::class)
    ->middleware('auth')
    ->name('logout');

Route::get('/preview/403', fn () => abort(403))->name('preview.403');
Route::get('/preview/404', fn () => abort(404))->name('preview.404');
Route::get('/preview/410', fn () => abort(410))->name('preview.410');
Route::get('/preview/500', fn () => response()->view('errors.500', [], 500))->name('preview.500');
