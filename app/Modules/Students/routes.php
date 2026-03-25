<?php

use Illuminate\Support\Facades\Route;
use App\Modules\Students\Controllers\StudentController;

Route::middleware('auth:sanctum')->prefix('students')->group(function () {
    Route::get('/', [StudentController::class, 'index']);
    Route::post('/', [StudentController::class, 'store']);
});