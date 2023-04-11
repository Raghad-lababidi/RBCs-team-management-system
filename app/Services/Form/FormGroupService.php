<?php

namespace App\Services\Form;
use App\Models\FormGroup;

/**
 * Class FormGroupService
 * @package App\Services
 */
class FormGroupService
{
    public static function create($group,$form_id)
    {
        $form_group = FormGroup::create([
            'name' => $group['name'],
            'description' => isset($group['description'])? $group['description'] : null,
            'index' =>$group['index'],
            'form_id' => $form_id,            
        ]);

        return $form_group;
    } 

}
