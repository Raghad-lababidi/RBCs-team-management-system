<?php

use App\Http\Controllers\API\Activity\ActivityController;
use App\Http\Controllers\API\Auth\AuthController;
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
Route::group(['prefix' => 'volunteer'], function () {

    //login volunteer
    Route::post('login', [AuthController::class, 'login']);

    Route::group(['middleware' => ['auth:sanctum', 'abilities:volunteer-api'] ], function () {

        //logout volunteer
        Route::post('logout', [AuthController::class, 'logout']);
    });

    // Activity
    Route::group(['prefix' => 'activity'], function () {
        // Route::post('create', [ActivityController::class, 'create'])->name('add_activity')->middleware('can:add_activity');
        Route::post('create', [ActivityController::class, 'create']);

    });

});
