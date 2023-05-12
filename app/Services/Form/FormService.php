<?php

namespace App\Services\Form;
use App\Models\Form;
use App\Enums\FormStatusEnum;
use Carbon\Carbon;
/**
 * Class FormService
 * @package App\Services
 */
class FormService
{
    public static function create($request)
    {
        if(isset($request->image)){
            $path = Storage::disk('public')->put('images/Forms', $request->image);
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

    public static function getForm($id)
    { 
        $form=Form::with('groups.fields.type')
            ->with('groups.fields.options')
            ->select('id','name','description','image','expired_date')
            ->find($id);

        return $form;
    } 

    public static function getFormByType($type_id)
    { 
        $form=Form::where('form_type_id',$type_id)->latest()->first();

        return $form;
    } 

    public static function formExpired($expired_date)
    {
    if (Carbon::parse($expired_date) < Carbon::now()) {
        return true;
    }
    return false;
    }

}
