<?php

namespace App\Services;
use App\Models\FormType;

/**
 * Class FormTypeService
 * @package App\Services
 */
class FormTypeService
{

    public static function create($request)
    {
        $type = FormType::create([
            'name' => $request->name,
        ]);

        return [];
    }


    public static function update($request)
    {
        $type = FormType::where('id', $request->type_id)->first();
        $type ->update([
            'name' => $request->name,
        ]);

        return [];
    }

    public static function all()
    {
        $data = [];

        $types = FormType::select('id', 'name')->get();
        $data = $types;

        return $data;
    }

    public static function getCertificateType()
    {
        $ids=[4,5,6];
        $types = FormType::select('id', 'name')->wherein('id', $ids)->get();

        return $types;
    }
}
