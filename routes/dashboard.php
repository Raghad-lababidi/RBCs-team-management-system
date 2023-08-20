<?php

use App\Http\Controllers\Dashboard\Auth\AuthController;
use App\Http\Controllers\Dashboard\Auth\ProfileController;
use App\Http\Controllers\Dashboard\Department\DepartmentController;
use App\Http\Controllers\Dashboard\Department\UnitController;
use App\Http\Controllers\Dashboard\Role\PermissionController;
use App\Http\Controllers\Dashboard\Role\RoleController;
use App\Http\Controllers\Dashboard\University\FacultyController;
use App\Http\Controllers\Dashboard\University\SubjectController;
use App\Http\Controllers\Dashboard\University\UniversityController;
use App\Http\Controllers\Dashboard\Form\FormTypeController;
use App\Http\Controllers\Dashboard\Form\FormController;
use App\Http\Controllers\Dashboard\Form\FieldTypeController;
use App\Http\Controllers\Dashboard\University\TeamController;
use App\Http\Controllers\Password\ForgetPasswordController;
use App\Http\Controllers\Password\ResetPasswordController;
use App\Http\Controllers\Dashboard\Form\FilledFormController;
use App\Http\Controllers\Dashboard\DocumentController;
use App\Http\Controllers\Dashboard\Statistics\StatisticsController;
use App\Http\Controllers\Dashboard\UserController;
use Illuminate\Support\Facades\Route;

use Illuminate\Http\Request;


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

//without auth

Route::get('show-form', [FormController::class, 'showForm'])->name('show_volunteer_form');
Route::post('create-reply', [FilledFormController::class, 'create'])->name('admin_add_filled_form');

Route::group(['prefix' => 'admin'], function () {

    //login admin
    Route::post('login', [AuthController::class, 'login']);

    //forget and reset password
    Route::post('password/forget', [ForgetPasswordController::class, 'forgetPassword']);
    Route::post('password/otp-check', [ResetPasswordController::class, 'otpCheck']);
    Route::post('password/reset', [ResetPasswordController::class, 'passwordReset']);

    Route::group(['middleware' => ['auth:sanctum', 'abilities:admin-api'] ], function () {

        //logout admin
        Route::post('logout', [AuthController::class, 'logout']);

        // Profile
        Route::group(['prefix' => 'profile'], function () {
            Route::post('change-password', [ProfileController::class, 'changePassword']);
            Route::post('change-photo', [ProfileController::class, 'updatePhoto']);
            Route::get('show', [ProfileController::class, 'getProfile']);
        });

        // Statistics
        Route::group(['prefix' => 'statistics'], function () {
            Route::get('default/show', [StatisticsController::class, 'showDefault'])->name('show_default_statistics')->middleware('can:show_default_statistics');
            Route::get('admin/show', [StatisticsController::class, 'adminStatistics']);
            Route::get('university/show', [StatisticsController::class, 'universityStatistics']);
            Route::get('faculty/show', [StatisticsController::class, 'facultyStatistics']);
            Route::get('certification/show', [StatisticsController::class, 'certificationStatistics']);
            Route::get('group-board/show', [StatisticsController::class, 'groupBoardStatistics']);
        });
        
        // Role
        Route::group(['prefix' => 'role'], function () {
            Route::post('create', [RoleController::class, 'create'])->name('add_role')->middleware('can:add_role');
            Route::post('update', [RoleController::class, 'update'])->name('update_role')->middleware('can:update_role');
            Route::get('all', [RoleController::class, 'all'])->name('get_all_roles')->middleware('can:get_all_role');
            Route::get('all-permissions', [PermissionController::class, 'all'])->name('get_all_permissions');
        });

        // Department
        Route::group(['prefix' => 'department'], function () {
            Route::post('create', [DepartmentController::class, 'create'])->name('add_department')->middleware('can:add_department');
            Route::post('update', [DepartmentController::class, 'update'])->name('update_department')->middleware('can:update_department');
            Route::get('all', [DepartmentController::class, 'all'])->name('get_all_departments')->middleware('can:get_all_departments');
        });

        // Unit
        Route::group(['prefix' => 'unit'], function () {
            Route::post('create', [UnitController::class, 'create'])->name('add_unit')->middleware('can:add_unit');
            Route::post('update', [UnitController::class, 'update'])->name('update_unit')->middleware('can:update_unit');
            Route::get('all', [UnitController::class, 'all'])->name('get_all_units')->middleware('can:get_all_units');
            Route::get('all_without_paginate', [UnitController::class, 'getAllWithoutPaginate'])->name('get_all_units_without_pagination')->middleware('can:get_all_units_without_pagination');
        });

        // University
        Route::group(['prefix' => 'university'], function () {
            Route::post('create', [UniversityController::class, 'create'])->name('add_university')->middleware('can:add_university');
            Route::post('update', [UniversityController::class, 'update'])->name('update_university')->middleware('can:update_university');
            Route::get('all', [UniversityController::class, 'all'])->name('get_all_universities')->middleware('can:get_all_universities');
            Route::get('all_without_paginate', [UniversityController::class, 'getAllWithoutPaginate'])->name('get_all_universities_without_pagination')->middleware('can:get_all_universities_without_pagination');

        });

        // Faculty
        Route::group(['prefix' => 'faculty'], function () {
            Route::post('create', [FacultyController::class, 'create'])->name('add_faculty')->middleware('can:add_faculty');
            Route::post('update', [FacultyController::class, 'update'])->name('update_faculty')->middleware('can:update_faculty');
            Route::get('all', [FacultyController::class, 'all'])->name('get_all_faculties')->middleware('can:get_all_faculties');
            Route::get('all_without_paginate', [FacultyController::class, 'getAllWithoutPaginate'])->name('get_all_faculties_without_pagination')->middleware('can:get_all_faculties_without_pagination');
        });

        // Subject
        Route::group(['prefix' => 'subject'], function () {
            Route::post('create', [SubjectController::class, 'create'])->name('add_subject')->middleware('can:add_subject');
            Route::post('update', [SubjectController::class, 'update'])->name('update_subject')->middleware('can:update_subject');
            Route::get('all', [SubjectController::class, 'all'])->name('get_all_subjects')->middleware('can:get_all_subjects');
        });

        // Team
        Route::group(['prefix' => 'team'], function () {
            Route::post('create', [TeamController::class, 'create'])->name('add_team');
            Route::post('update', [TeamController::class, 'update'])->name('update_team')->middleware('can:update_team');
            Route::get('all', [TeamController::class, 'all'])->name('get_all_teams')->middleware('can:get_all_teams');
        });

        //Form Type
        Route::group(['prefix' => 'form-type'], function () {
            Route::post('create', [FormTypeController::class, 'create'])->name('add_type')->middleware('can:add_type');
            Route::post('update', [FormTypeController::class, 'update'])->name('update_type')->middleware('can:update_type');
            Route::get('all', [FormTypeController::class, 'all'])->name('get_all_form_types')->middleware('can:get_all_form_types');
        });

        // Form
        Route::group(['prefix' => 'form'], function () {
            Route::post('create', [FormController::class, 'create'])->name('add_form')->middleware('can:add_form');
            Route::get('all', [FormController::class, 'getForms'])->name('get_forms')->middleware('can:get_forms');
            Route::get('show', [FormController::class, 'showForm'])->name('admin_show_form')->middleware('can:admin_show_form');
            Route::post('delete', [FormController::class, 'delete'])->name('delete_form')->middleware('can:delete_form');
            Route::get('replies', [FilledFormController::class, 'replies'])->name('form_replies')->middleware('can:form_replies');
            Route::get('show-reply', [FilledFormController::class, 'show'])->name('show_reply')->middleware('can:show_reply');
            Route::post('update-status', [FormController::class, 'updateStatus'])->name('update_form_status')->middleware('can:update_form_status');
            Route::get('templates', [FormController::class, 'getTemplateForms'])->name('template_forms')->middleware('can:template_forms');
            Route::post('update-template', [FormController::class, 'updateTemplate'])->name('update_form_template')->middleware('can:update_form_template');
            Route::post('reply/update-status', [FilledFormController::class, 'updateStatus'])->name('update_reply_status')->middleware('can:update_reply_status');
        });

        // Leave Form
        Route::group(['prefix' => 'leave'], function () {
            Route::post('replay', [FormController::class, 'replayLeave'])->name('replay_leave')->middleware('can:replay_leave');
        });

        // Off-Unactive Form
        Route::group(['prefix' => 'unactive'], function () {
            Route::post('replay', [FormController::class, 'replayUnactive'])->name('replay_unactive')->middleware('can:replay_unactive');
        });

        // Field Type
        Route::group(['prefix' => 'field-type'], function () {
            Route::get('all', [FieldTypeController::class, 'all'])->name('get_all_field_types')->middleware('can:get_all_field_types');
        });

        //profile
        Route::group(['prefix' => 'profile'], function () {
        Route::post('change-password', [ResetPasswordController::class, 'change']);
        });

        //Document
        Route::group(['prefix' => 'document'], function () {
          Route::post('create', [DocumentController::class, 'create'])->name('add_document')->middleware('can:add_document');
          Route::get('all', [DocumentController::class, 'all'])->name('get_documents')->middleware('can:get_documents');
       });

        //User
        Route::group(['prefix' => 'user'], function () {
          Route::post('add', [UserController::class, 'create'])->name('add_user');//->middleware('can:add_user');
          Route::post('give-role', [UserController::class, 'giveRole'])->name('give_role');
          Route::post('remove-role', [UserController::class, 'removeRole'])->name('remove_role')->middleware('can:remove_role');
          Route::get('roles', [UserController::class, 'getRoles'])->name('get_roles')->middleware('can:get_roles');
          Route::get('all/university', [UserController::class, 'allUniversity'])->name('get_all_university_users')->middleware('can:get_all_university_users');
          Route::get('all/faculty', [UserController::class, 'allFaculty'])->name('get_all_faculty_users')->middleware('can:get_all_faculty_users');
          Route::get('all', [UserController::class, 'all'])->name('get_all_users')->middleware('can:get_all_users');
          Route::get('account', [UserController::class, 'getAccount'])->name('get_user_account')->middleware('can:get_user_account');
          Route::post('give-warning', [UserController::class, 'giveWarning'])->name('give_warning');
          Route::post('give-honoring', [UserController::class, 'giveHonoring'])->name('give_honoring');
       });
       
    });

});