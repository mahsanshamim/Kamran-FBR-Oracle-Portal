<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\AuthController;

// Public routes (no auth required)
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

// Protected routes (authentication required)
Route::middleware('auth.session')->group(function () {
    Route::get('/sales', [SalesController::class, 'index'])->name('sales.index');
    Route::post('/api/search-invoice', [SalesController::class, 'search'])->name('sales.search');
    Route::post('/api/post-to-fbr', [SalesController::class, 'postToFbrApi'])->name('sales.postToFbr');
    Route::get('/print-invoice', [SalesController::class, 'print'])->name('sales.print');
});

Route::get('/oracle/ping', function () {
    try {
        DB::connection('oracle')->select('select 1 as ping from dual');

        return response()->json([
            'ok' => true,
            'message' => 'Oracle connection successful.',
            'error' => null,
        ]);
    } catch (Throwable $exception) {
        return response()->json([
            'ok' => false,
            'message' => 'Oracle connection failed.',
            'error' => $exception->getMessage(),
        ]);
    }
});
