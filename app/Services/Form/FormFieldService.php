<?php

namespace App\Services\Form;
use App\Models\FormField;

/**
 * Class FormFieldService
 * @package App\Services
 */
class FormFieldService
{
    public static function create($field,$form_group_id)
    {
        $form_field=FormField::create([
            'name' => $field['name'],
            'index' =>$field['index'],
            'is_optional' => $field['is_optional'],
            'field_type_id' => $field['field_type_id'],
            'form_group_id' => $form_group_id,
            
        ]);

        return $form_field;
    } 

    

}
