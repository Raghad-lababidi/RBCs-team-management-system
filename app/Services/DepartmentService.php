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
        $department = Department::create([
            'name' => $request->name,
            'create_date' => $request->create_date,
        ]);

        return true;
    }

}
