<?php

namespace App\Http\Controllers\Dashboard\Role;

use App\Http\Controllers\Controller;
use App\Services\PermissionService;
use Illuminate\Http\Request;

class PermissionController extends Controller
{
    public function all()
    {
        try {
            $success = PermissionService::all();

            return $this->sendResponse(__('messages.get_data_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('messages.get_data_error'), 500);
        }
    }
}
