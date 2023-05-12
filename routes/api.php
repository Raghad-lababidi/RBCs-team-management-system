<?php

use App\Http\Controllers\API\Activity\ActivityController;
use App\Http\Controllers\API\Activity\TaskController;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\Password\ForgetPasswordController;
use App\Http\Controllers\Password\ResetPasswordController;
use App\Http\Controllers\API\Form\FormTypeController;
use App\Http\Controllers\API\Form\FormController;
use App\Http\Controllers\API\Form\FilledFormController;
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

        //Form 
        Route::group(['prefix' => 'form'], function () {
            Route::get('certificate-type', [FormTypeController::class, 'getCertificateType'])->name('certificate_type');//->middleware('can:certificate_type');
            Route::get('certificate-forms', [FormController::class, 'getCertificateForm'])->name('certificate_forms');//->middleware('can:certificate_forms');
            Route::get('show', [FormController::class, 'showForm'])->name('show_form');//->middleware('can:show_form');
            Route::post('create', [FilledFormController::class, 'create'])->name('add_filled_form');//->middleware('can:add_filled_form');
   
        });

        //profile
        Route::group(['prefix' => 'profile'], function () {
              Route::post('change-password', [ResetPasswordController::class, 'change']);
            });

    });
});
