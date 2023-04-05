<?php

namespace App\Http\Controllers\Dashboard\Department;

use App\Http\Controllers\Controller;
use App\Http\Requests\Unit\StoreUnitRequest;
use App\Http\Requests\Unit\UpdateUnitRequest;
use App\Services\UnitService;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    public function create(StoreUnitRequest $request)
    {
        try {
            $success = UnitService::create($request);

            return $this->sendResponse(__('messages.added_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.add_error'), 500);
        }
    }

    public function update(UpdateUnitRequest $request)
    {
        try {
            $success = UnitService::update($request);

            return $this->sendResponse(__('messages.updated_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.update_error'), 500);
        }
    }

    public function all(GetAllUnitsRequest $request)
    {
        try {
            $success = PermissionService::all($request);

            return $this->sendResponse(__('messages.get_data_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.get_data_error'), 500);
        }
    }
}
