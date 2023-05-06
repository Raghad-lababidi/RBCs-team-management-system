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

    public static function update($request)
    {
        $department = Department::where('id', $request->department_id)->first();

        $department->name = isset($request->name)?$request->name : $department->name;
        $department->created_date = isset($request->created_date)?$request->created_date : $department->created_date;
        
        $department->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $departments = Department::with('units');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $departments->where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $departments = $departments->paginate($per_page);
        
        $data = $departments;

        return $data;
    }

}
