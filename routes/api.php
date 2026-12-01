<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::middleware('auth:api')->get('/user', function (Request $request) {
    return $request->user();
});

/*
| Public AI endpoints — used by the public website (no login required).
*/
Route::middleware('throttle:20,1')->prefix('import-cost')->group(function () {
    Route::get('estimate', [\App\Http\Controllers\Api\ImportCostController::class, 'estimate']);
    Route::get('recommend', [\App\Http\Controllers\Api\ImportCostController::class, 'recommend']);
    Route::post('chat', [\App\Http\Controllers\Api\ImportCostController::class, 'chat']);
    Route::post('vehicle-question', [\App\Http\Controllers\Api\ImportCostController::class, 'vehicleQuestion']);
    Route::post('suggest-destination', [\App\Http\Controllers\Api\ImportCostController::class, 'suggestDestination']);
});

/*
| Protected endpoints — rate configuration and history (admin only).
*/
Route::middleware(['auth:api', 'permission:stock-edit'])->prefix('import-rates')->group(function () {
    Route::get('rates', [\App\Http\Controllers\Api\ImportRateController::class, 'getRates']);
    Route::put('rates', [\App\Http\Controllers\Api\ImportRateController::class, 'updateRates']);
    Route::get('history', [\App\Http\Controllers\Api\ImportRateController::class, 'getHistory']);
    Route::post('history', [\App\Http\Controllers\Api\ImportRateController::class, 'saveToHistory']);
});
