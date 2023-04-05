<?php

namespace App\Http\Controllers\Dashboard\Role;

use App\Http\Controllers\Controller;
use App\Services\RoleService;
use Illuminate\Http\Request;

class RoleController extends Controller
{
    public function all(GetAllRolesRequest $request)
    {
        try {
            $success = RoleService::all($request);

            return $this->sendResponse(__('messages.get_data_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.get_data_error'), 500);
        }
    }

    public function create(StoreRoleRequest $request)
    {
        try {
            $success = RoleService::create($request);

            return $this->sendResponse(__('messages.added_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.add_error'), 500);
        }
    }

    public function update(UpdateRoleRequest $request)
    {
        try {
            $success = RoleService::update($request);

            return $this->sendResponse(__('messages.updated_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.update_error'), 500);
        }
    }
}
