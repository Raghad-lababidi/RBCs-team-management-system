<?php

namespace App\Services;

use App\Models\Department;

/**
 * Class DepartmentService
 * @package App\Services
 */
class DepartmentService
{
    public static function create($request)
    {
        Department::create([
            'name' => $request->name,
            'created_date' => $request->created_date,
        ]);

        return [];
    }

}
