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

}
