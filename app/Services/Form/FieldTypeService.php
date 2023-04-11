<?php

namespace App\Services\Form;
use App\Models\FieldType;

/**
 * Class FieldTypeService
 * @package App\Services
 */
class FieldTypeService 
{
    public static function create($request)
    {
        $field_type=FieldType::create([
            'name' => $request->name,
        ]);

        return $field_type;
    }

    public static function all()
    {
        $data = [];

        $types = FieldType::select('id', 'name')->get();
        $data = $types;

        return $data;
    }
}
