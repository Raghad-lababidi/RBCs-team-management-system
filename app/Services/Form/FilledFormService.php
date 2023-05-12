<?php

namespace App\Services\Form;
use App\Models\FilledForm;
use App\Enums\FilledFormStatusEnum;

/**
 * Class FilledFormService
 * @package App\Services
 */
class FilledFormService
{
    public static function create($request)
    {
        $filled_form=FilledForm::create([
            'fill_date' => $request->fill_date,
            'status' => FilledFormStatusEnum::Waiting(),
            'form_id' => $request->form_id,
            'user_id' => $request->user_id,
           
        ]);

        return $filled_form;
    } 
}
