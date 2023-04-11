<?php

namespace App\Services\Form;
use App\Models\Option;

/**
 * Class OptionService
 * @package App\Services
 */
class OptionService
{

    public static function create($option)
    {
        $option=Option::create([
            'name' => $option['name'],
        ]);

        return $option;
    } 
}
