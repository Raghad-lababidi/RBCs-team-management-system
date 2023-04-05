<?php

use App\Http\Controllers\Dashboard\Department\DepartmentController;
use App\Http\Controllers\Dashboard\Department\UnitController;
use App\Http\Controllers\Dashboard\Role\PermissionController;
use App\Http\Controllers\Dashboard\Role\RoleController;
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

        // Role
        Route::group(['prefix' => 'role'], function () {
            Route::post('create', [RoleController::class, 'create'])->name('add_role')->middleware('can:add_role');
            Route::post('update', [RoleController::class, 'update'])->name('update_role')->middleware('can:update_role');
            Route::get('all', [RoleController::class, 'all'])->name('get_all_roles')->middleware('can:get_all_role');
            Route::get('all-permissions', [PermissionController::class, 'all'])->name('get_all_permissions');
        });

        Route::group(['prefix' => 'department'], function () {
            Route::post('create', [DepartmentController::class, 'create'])->name('add_department')->middleware('can:add_department');
            Route::post('update', [DepartmentController::class, 'update'])->name('update_department')->middleware('can:update_department');
            Route::get('all', [DepartmentController::class, 'all'])->name('get_all_departments')->middleware('can:get_all_departments');
        });

        Route::group(['prefix' => 'unit'], function () {
            Route::post('create', [UnitController::class, 'create'])->name('add_unit')->middleware('can:add_unit');
            Route::post('update', [UnitController::class, 'update'])->name('update_unit')->middleware('can:update_unit');
            Route::get('all', [UnitController::class, 'all'])->name('get_all_units')->middleware('can:get_all_units');
        });
    });

});