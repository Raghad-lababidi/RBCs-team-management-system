<?php

namespace App\Services\Form;
use App\Models\FilledFormField;

/**
 * Class FilledFormFieldService
 * @package App\Services
 */
class FilledFormFieldService
{

    public static function create($field,$filled_form_id)
    {
        $filled_form_field=FilledFormField::create([
            'filled_form_id' => $filled_form_id,
            'form_field_id' => $field->form_field_id,
            'selected_option_id' => isset($field->selected_option_id)? $field->selected_option_id : null,
            'is_checked' => isset($field->is_checked)? $field->is_checked : null,
            'text_value' => isset($field->text_value)? $field->text_value : null,
            'numeric_value' => isset($field->numeric_value)? $field->numeric_value : null,
            'date_time_value' => isset($field->date_time_value)? $field->date_time_value : null,
           
        ]);

        return $filled_form_field;
    } 

    public static function add($field,$filled_form_id)
    {
        $filled_form_field=FilledFormField::create([
            'filled_form_id' => $filled_form_id,
            'form_field_id' => $field['form_field_id'],
            'selected_option_id' => isset($field['selected_option_id'])? $field['selected_option_id'] : null,
            'is_checked' => isset($field['is_checked'])? $field['is_checked'] : null,
            'text_value' => isset($field['text_value'])? $field['text_value'] : null,
            'numeric_value' => isset($field['numeric_value'])? $field['numeric_value'] : null,
            'date_time_value' => isset($field['date_time_value'])? $field['date_time_value'] : null,
           
        ]);

        return $filled_form_field;
    } 



}
