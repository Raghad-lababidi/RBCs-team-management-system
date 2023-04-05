<?php

namespace App\Http\Controllers\Dashboard\Department;

use App\Http\Controllers\Controller;
use App\Http\Requests\Department\StoreDepartmentRequest;
use App\Http\Requests\Department\UpdateDepartmentRequest;
use App\Services\DepartmentService;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function create(StoreDepartmentRequest $request)
    {
        try {
            $success = DepartmentService::create($request);

            return $this->sendResponse(__('messages.added_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.add_error'), 500);
        }
    }

    public function update(UpdateDepartmentRequest $request)
    {
        try {
            $success = DepartmentService::update($request);

            return $this->sendResponse(__('messages.updated_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.update_error'), 500);
        }
    }

    public function all(GetAllDepartmentsRequest $request)
    {
        try {
            $success = PermissionService::all($request);

            return $this->sendResponse(__('messages.get_data_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.get_data_error'), 500);
        }
    }
}
