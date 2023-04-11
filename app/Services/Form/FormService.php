<?php

namespace App\Services\Form;
use App\Models\Form;
use App\Enums\FormStatusEnum;

/**
 * Class FormService
 * @package App\Services
 */
class FormService
{
    public static function create($request)
    {
        if(isset($request->image)){
            $path = Storage::disk('public')->put('Images/FormsImages', $request->image);
        }
        
        $form=Form::create([
            'name' => $request->name,
            'description' => isset($request->description)? $request->description : null,
            'image' => isset($path)? $path : null,
            'status' => FormStatusEnum::Active(),
            'is_template' => $request->is_template,
            'expired_date' => isset($request->expired_date)? $request->expired_date : null,
            'form_type_id' => $request->form_type_id,
            'user_id' => $request->user_id,
        ]);

        return $form;
    } 

}
