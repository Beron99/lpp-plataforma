<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Public\LandingController;
use App\Http\Controllers\Public\CheckoutController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Member\EbookController;
use App\Http\Controllers\Member\AudiobookController;
use App\Http\Controllers\Member\HomeController;
use App\Http\Controllers\Member\ProgressController;

// Rota padrão para teste
Route::get('/', function () {
    return view('welcome');
});

// Landing Page e Checkout
Route::get('/landing', [LandingController::class, 'index'])->name('landing');
Route::get('/checkout/{plano}', [CheckoutController::class, 'show'])->name('checkout');
Route::post('/checkout/calcular-frete', [CheckoutController::class, 'calcularFrete']);
Route::post('/checkout/processar', [CheckoutController::class, 'processar'])->name('checkout.processar');
Route::get('/checkout/successo/{pedido}', [CheckoutController::class, 'sucesso'])->name('checkout.sucesso');

// Autenticação Customizada
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Admin Auth
use App\Http\Controllers\Admin\Auth\LoginController as AdminLoginController;
Route::get('/admin/login', [AdminLoginController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AdminLoginController::class, 'login'])->name('admin.login.submit');
Route::post('/admin/logout', [AdminLoginController::class, 'logout'])->name('admin.logout');

// Área do Membro
Route::middleware(['auth:membro'])->prefix('membro')->name('member.')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    
    // Ebooks
    Route::get('/ebooks', [EbookController::class, 'index'])->name('ebooks.index');
    Route::get('/ebooks/{ebook}', [EbookController::class, 'show'])->name('ebooks.show');
    Route::get('/ebooks/{ebook}/ler', [EbookController::class, 'player'])->name('ebooks.player');

    // Audiobooks
    Route::get('/audiobooks', [AudiobookController::class, 'index'])->name('audiobooks.index');
    Route::get('/audiobooks/{audiobook}', [AudiobookController::class, 'show'])->name('audiobooks.show');
    Route::get('/audiobooks/{audiobook}/ouvir', [AudiobookController::class, 'player'])->name('audiobooks.player');
    
    // Progresso
    Route::post('/progress/ebook', [ProgressController::class, 'saveEbookProgress'])->name('progress.ebook.save');
    Route::get('/progress/ebook/{ebook}', [ProgressController::class, 'getEbookProgress'])->name('progress.ebook.get');
    Route::post('/progress/audiobook', [ProgressController::class, 'saveAudioProgress'])->name('progress.audiobook.save');
    Route::get('/progress/audiobook/{audiobook}', [ProgressController::class, 'getAudioProgress'])->name('progress.audiobook.get');
});
