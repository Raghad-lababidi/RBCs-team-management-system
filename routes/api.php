<?php

use App\Http\Controllers\API\Activity\ActivityController;
use App\Http\Controllers\API\Activity\TaskController;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\Password\ForgetPasswordController;
use App\Http\Controllers\Password\ResetPasswordController;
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

    //forget and reset password
    Route::post('password/forget', [ForgetPasswordController::class, 'forgetPassword']);
    Route::post('password/otp-check', [ResetPasswordController::class, 'otpCheck']);
    Route::post('password/reset', [ResetPasswordController::class, 'passwordReset']);

    Route::group(['middleware' => ['auth:sanctum', 'abilities:volunteer-api'] ], function () {

        //logout volunteer
        Route::post('logout', [AuthController::class, 'logout']);

        // Activity
        Route::group(['prefix' => 'activity'], function () {
            Route::post('create', [ActivityController::class, 'create'])->name('add_activity');//->middleware('can:add_activity');
        });

        // Task
        Route::group(['prefix' => 'task'], function () {
            Route::post('create', [TaskController::class, 'create'])->name('add_task');//->middleware('can:add_task');
        });

    });
});
