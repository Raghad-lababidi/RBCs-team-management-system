<?php

use App\Http\Controllers\API\Activity\ActivityController;
use App\Http\Controllers\API\Activity\TaskController;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Home\HomeController;
use App\Http\Controllers\API\Team\BonusController;
use App\Http\Controllers\API\Team\TeamController;
use App\Http\Controllers\Password\ForgetPasswordController;
use App\Http\Controllers\Password\ResetPasswordController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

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

    // Route::group(['middleware' => ['auth:sanctum', 'abilities:volunteer-api'] ], function () {

        //logout volunteer
        Route::post('logout', [AuthController::class, 'logout']);

        // Activity
        Route::group(['prefix' => 'activity'], function () {
            Route::post('create', [ActivityController::class, 'create'])->name('add_activity');//->middleware('can:add_activity');
            Route::get('all', [ActivityController::class, 'all'])->name('all_activities');//->middleware('can:all_activities');
            Route::post('update-status', [ActivityController::class, 'updateStatus'])->name('update_activity_status');//->middleware('can:update_activity_status');
        });

        // Task
        Route::group(['prefix' => 'task'], function () {
            Route::post('create', [TaskController::class, 'create'])->name('add_task');//->middleware('can:add_task');
            Route::post('update-status', [TaskController::class, 'updateStatus'])->name('update_task_status');//->middleware('can:update_task_status');

        });

        // Team
        Route::group(['prefix' => 'team'], function () {
            Route::get('details', [TeamController::class, 'getDetails'])->name('get_details');//->middleware('can:get_details');
        });

        // Home
        Route::group(['prefix' => 'home'], function () {
            Route::get('get', [HomeController::class, 'getHome'])->name('get_home');//->middleware('can:get_home');
        });

        // Bonus
        Route::group(['prefix' => 'bonus'], function () {
            Route::post('give', [BonusController::class, 'give'])->name('give_bonus');//->middleware('can:give_bonus');
        });

    // });
});
