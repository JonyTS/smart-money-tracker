<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\TradingController;


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.post');

// RUTA PARA SINCRONIZAR DESDE METATRADER 5 (PYTHON)
Route::post('/mt5/sync', [TradingController::class, 'syncFromMt5'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->name('mt5.sync');

// RUTAS PROTEGIDAS (REQUIEREN SESIÓN INICIADA)
Route::middleware('auth')->group(function () {
    Route::get('/', [TradingController::class, 'index'])->name('trading.index');
    Route::post('/toggle-role', [TradingController::class, 'toggleRole'])->name('trading.toggleRole');
    Route::post('/trades', [TradingController::class, 'storeTrade'])->name('trades.store');
    Route::post('/calendar/refresh', [TradingController::class, 'refreshCalendar'])->name('calendar.refresh');
    Route::get('/trades/export', [TradingController::class, 'exportExcel'])->name('trades.export');
    Route::put('/trades/{trade}', [TradingController::class, 'updateTrade'])->name('trades.update');
    Route::put('/risk', [TradingController::class, 'updateRisk'])->name('risk.update');

    // RUTAS EXCLUSIVAS DEL ADMINISTRADOR (VALIDADAS CON POLICY)
    Route::delete('/trades/{trade}', [TradingController::class, 'destroyTrade'])->name('trades.destroy');
    Route::put('/risk-settings', [TradingController::class, 'updateRisk'])->name('risk.update');
    Route::patch('/users/{user}/toggle', [TradingController::class, 'toggleUserStatus'])->name('users.toggle');
    Route::post('/users', [TradingController::class, 'storeUser'])->name('users.store');
    Route::post('/demo/reset', [TradingController::class, 'resetDemo'])->name('demo.reset');
});