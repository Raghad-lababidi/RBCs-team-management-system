<?php

namespace App\Services;

use App\Models\Unit;

/**
 * Class UnitService
 * @package App\Services
 */
class UnitService
{
    public static function create($request)
    {
        Unit::create([
            'name' => $request->name,
            'department_id' => $request->department_id,
        ]);

        return [];
    }

    public static function update($request)
    {
        $unit = Unit::where('id', $request->unit_id)->first();

        $unit->name = isset($request->name)?$request->name : $unit->name;
        $unit->department_id = isset($request->department_id)?$request->department_id : $unit->department_id;
        
        $unit->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $units = Unit::with('department','roles');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $units->where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $units = $units->paginate($per_page);

        $data = $units;

        return $data;
    }

    public static function allًWithoutPagination($request)
    {
        $data = [];

        $units = Unit::all();

        $data = $units;

        return $data;
    }

}
