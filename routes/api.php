<?php

use App\Modules\Todo\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::prefix('todos')->name('todos.')->group(function () {
    Route::apiResource('', TodoController::class);
    Route::get('/export', [TodoController::class, 'export'])->name('export');
    Route::get('/chart', [TodoController::class, 'chart']);
});
