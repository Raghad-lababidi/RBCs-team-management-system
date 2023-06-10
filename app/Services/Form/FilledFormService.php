<?php

namespace App\Services\Form;
use App\Models\FilledForm;
use App\Enums\FilledFormStatusEnum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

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
            'user_id' => isset(Auth::user()->id)? Auth::user()->id :null
        ]);

        return $filled_form;
    } 

    public static function show($filled_id)
    { 
        $filled_form = FilledForm::with(['fields.formField'])
        ->with('fields.option')->with(['fields'])->with(['user' =>function($query){
            $query->select('id','ar_full_name');
        }])
        ->where('id',$filled_id)->first();

        return $filled_form;
    }

    public static function replies($request)
    { 
        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $filled_forms = FilledForm::with(['user' =>function($query){
            $query->select('id','ar_full_name');
        }])
        ->where('form_id', $request->form_id);
        
        if(isset($request->search)){
            $search_keyword = $request->search;
            $filled_forms->whereHas('user', function ($query)use($search_keyword){
                $query->where('ar_full_name', 'LIKE', '%' . $search_keyword . '%' );
            }); 
            
        if(isset($request->status)){  
             $filled_forms->where('status',$request->status);
            }
        if(isset($request->sort_order)){
            $filled_forms->orderBY('fill_date',$request->sort_order);
            }
        }

        $filled_forms = $filled_forms->paginate($per_page);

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
