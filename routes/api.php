<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/dynamic-fields', [\App\Http\Controllers\ConfigurationController::class, 'apiDynamicFields'])->name('api.dynamic-fields.sanctum');
});

