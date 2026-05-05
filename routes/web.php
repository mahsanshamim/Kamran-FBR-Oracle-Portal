<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SalesController;

Route::get('/', [SalesController::class, 'index'])->name('sales.index');
Route::post('/api/search-invoice', [SalesController::class, 'search']);
Route::post('/api/post-to-fbr', [SalesController::class, 'postToFbrApi']);
Route::get('/print-invoice', [SalesController::class, 'print'])->name('sales.print');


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
