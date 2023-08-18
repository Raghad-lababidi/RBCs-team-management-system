<?php

use App\Http\Controllers\API\Activity\ActivityController;
use App\Http\Controllers\API\Activity\TaskController;
use App\Http\Controllers\API\Auth\AuthController;
use App\Http\Controllers\API\Home\HomeController;
use App\Http\Controllers\API\Team\BonusController;
use App\Http\Controllers\API\Team\TeamController;
use App\Http\Controllers\Password\ForgetPasswordController;
use App\Http\Controllers\Password\ResetPasswordController;
use App\Http\Controllers\API\Form\FormTypeController;
use App\Http\Controllers\API\Form\FormController;
use App\Http\Controllers\API\Form\FilledFormController;
use App\Http\Controllers\API\Notification\NotificationController;
use App\Http\Controllers\API\Recommendation\RecommendationController;
use App\Http\Controllers\API\UserController;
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
            Route::post('create', [ActivityController::class, 'create'])->name('add_activity')->middleware('can:add_activity');
            Route::get('all', [ActivityController::class, 'all'])->name('all_activities')->middleware('can:all_activities');
            Route::post('update-status', [ActivityController::class, 'updateStatus'])->name('update_activity_status')->middleware('can:update_activity_status');
            Route::post('delete', [ActivityController::class, 'delete'])->name('delete_activity')->middleware('can:delete_activity');
            Route::post('complete', [ActivityController::class, 'completeActivity'])->name('complete_activity')->middleware('can:complete_activity');
        });

        // Task
        Route::group(['prefix' => 'task'], function () {
            Route::post('create', [TaskController::class, 'create'])->name('add_task')->middleware('can:add_task');
            Route::post('update-status', [TaskController::class, 'updateStatus'])->name('update_task_status')->middleware('can:update_task_status');
            Route::post('complete', [TaskController::class, 'completeTask'])->name('complete_task')->middleware('can:complete_task');
            Route::post('delete', [TaskController::class, 'delete'])->name('delete_task')->middleware('can:delete_task');
        });

        // Team
        Route::group(['prefix' => 'team'], function () {
            Route::get('details', [TeamController::class, 'getDetails'])->name('get_details')->middleware('can:get_details');
            Route::get('members', [TeamController::class, 'getMembers'])->name('get_members')->middleware('can:get_members');
            Route::get('my-teams', [TeamController::class, 'getMyTeams'])->name('my_teams')->middleware('can:my_teams');
        });

        // Home
        Route::group(['prefix' => 'home'], function () {
            Route::get('get', [HomeController::class, 'getHome'])->name('get_home')->middleware('can:get_home');
        });

        // Bonus
        Route::group(['prefix' => 'bonus'], function () {
            Route::post('give', [BonusController::class, 'give'])->name('give_bonus')->middleware('can:give_bonus');
        });

        //Form 
        Route::group(['prefix' => 'form'], function () {
            Route::get('certificate-type', [FormTypeController::class, 'getCertificateType'])->name('certificate_type')->middleware('can:certificate_type');
            Route::get('certificate-forms', [FormController::class, 'getCertificateForm'])->name('certificate_forms')->middleware('can:certificate_forms');
            Route::get('all', [FormController::class, 'showForms'])->name('show_forms')->middleware('can:show_forms');
            Route::get('show', [FormController::class, 'showForm'])->name('show_form')->middleware('can:show_form');
            Route::post('create', [FilledFormController::class, 'create'])->name('add_filled_form')->middleware('can:add_filled_form');
   
        });

        //profile
        Route::group(['prefix' => 'profile'], function () {
              Route::post('change-password', [ResetPasswordController::class, 'change']);
              Route::post('change-photo', [UserController::class, 'updatePhoto']);
              Route::get('show', [UserController::class, 'getProfile']);
            });

        Route::get('filled-form', [UserController::class, 'getFilledForm']);


        Route::group(['prefix' => 'notification'], function () {
            Route::get('show', [NotificationController::class, 'show']);
          });

        Route::group(['prefix' => 'recommendation'], function () {
            Route::get('get', [RecommendationController::class, 'get']);
          });
    });
});
