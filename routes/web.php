<?php

use App\Http\Controllers\AppController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

// ─── A newsletter pública (navbar + rodapé) ──────────────────
Route::get('/', [SiteController::class, 'home'])->name('home');
Route::get('/edicoes', [SiteController::class, 'archive'])->name('archive');
Route::get('/edicao/{slug}', [SiteController::class, 'issue'])->name('issue');
Route::get('/assinar', [SiteController::class, 'subscribe'])->name('subscribe');
Route::get('/sobre', [SiteController::class, 'about'])->name('about');

// ─── Autenticação (só visitante, layout em branco) ───────────
Route::middleware('guest.mock')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/registro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/registro', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ─── Área logada (sidebar + topbar, auth-gated mock) ─────────
Route::middleware('auth.mock')->group(function () {
    Route::get('/app', [AppController::class, 'dashboard'])->name('dashboard');
    Route::get('/app/campanhas', [AppController::class, 'campaigns'])->name('app.campaigns');
    Route::get('/app/campanhas/{id}', [AppController::class, 'campaignEditor'])->name('app.campaign-editor');
    Route::get('/app/assinantes', [AppController::class, 'subscribers'])->name('app.subscribers');
    Route::get('/app/segmentos', [AppController::class, 'segments'])->name('app.segments');
    Route::get('/app/automacoes', [AppController::class, 'automations'])->name('app.automations');
    Route::get('/app/relatorios', [AppController::class, 'reports'])->name('app.reports');
    Route::get('/app/configuracoes', [AppController::class, 'settings'])->name('app.settings');
});

// ─── Fallback 404 ────────────────────────────────────────────
Route::fallback(fn () => response()->view('pages.not-found', ['pageTitle' => '404'], 404));
