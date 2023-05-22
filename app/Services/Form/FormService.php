<?php

namespace App\Services\Form;
use App\Models\Form;
use App\Enums\FormStatusEnum;
use Carbon\Carbon;
use App\Services\ImageService;
/**
 * Class FormService
 * @package App\Services
 */
class FormService
{
    public static function create($request)
    {
        if(isset($request->image)){
            $new_form_image = ImageService::upload_image($request->file('image'), 'images/Form');
        }
        
        $form=Form::create([
            'name' => $request->name,
            'description' => isset($request->description)? $request->description : null,
            'image' => isset($new_form_image )? $new_form_image: null,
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

    public static function updateStatus($request)
    {
        $task = Form::where('id', $request->form_id)->first();

        $task->status = FormStatusEnum::getStatus($request->new_status);
        
        $task->save();

        return [];
    }

    public static function getTemplateForms()
    { 
        $forms=Form::select('id','name')->where('is_template',1)->get();

        return $forms;
    }

    public static function updateTemplate($request)
    {
        $form = Form::where('id', $request->form_id)->first();

        $form->is_template = $request->new_status;
        
        $form->save();

        return [];
    }

}
