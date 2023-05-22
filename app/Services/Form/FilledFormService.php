<?php

namespace App\Services\Form;
use App\Models\FilledForm;
use App\Enums\FilledFormStatusEnum;
use Illuminate\Support\Facades\DB;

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

    public static function replies($form_id)
    { 
        $filled_forms = FilledForm::with(['fields.formField'])
        ->with('fields.option')->with(['fields'])->with(['user' =>function($query){
            $query->select('id','ar_full_name');
        }])
        ->where('form_id',$form_id)->get();

        return $filled_forms;
    }

    public static function updateStatus($request)
    {
        $task = FilledForm::where('id', $request->filled_form_id)->first();

        $task->status = FilledFormStatusEnum::getStatus($request->new_status);
        
        $task->save();

        return [];
    }
}
