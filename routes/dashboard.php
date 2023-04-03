<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your Dashboard. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::group(['prefix' => 'admin'], function () {

    //login admin
    Route::post('login', [App\Http\Controllers\Auth\Admin\AuthController::class, 'login']);

    Route::group(['middleware' => ['auth:sanctum', 'abilities:admin-api'] ], function () {

        //logout admin
        Route::post('logout', [App\Http\Controllers\Auth\Admin\AuthController::class, 'logout']);
   
});

});
