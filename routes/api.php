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
|
| Only the three routes the site widgets actually call. The conversational
| /chat and /vehicle-question endpoints were never called by any view and just
| exposed unauthenticated AI calls, so both the routes and their controller
| methods were removed.
*/
Route::middleware('throttle:20,1')->prefix('import-cost')->group(function () {
    Route::get('estimate', [\App\Http\Controllers\Api\ImportCostController::class, 'estimate']);
    Route::get('recommend', [\App\Http\Controllers\Api\ImportCostController::class, 'recommend']);
    Route::post('suggest-destination', [\App\Http\Controllers\Api\ImportCostController::class, 'suggestDestination']);
});

/*
| Rate configuration and history are admin-only and live on the session-authed
| web routes in routes/web.php (admin/import-rates/*). The old auth:api group
| below was removed because the api guard uses the "token" driver while the
| users table has no api_token column, so every request could only ever 401.
*/
