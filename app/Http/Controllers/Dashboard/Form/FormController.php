<?php

namespace App\Http\Controllers\Dashboard\Form;

use App\Http\Controllers\Controller;
use App\Services\Form\FormService;
use App\Services\Form\FormFieldService;
use App\Services\Form\FormGroupService;
use App\Services\Form\OptionService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class FormController extends Controller
{
    public function create(Request $request)
    {
        try {
            DB::beginTransaction();
            $form = FormService::create($request);
            if(isset($request->form_groups)){
            $form_groups = $request->form_groups;
            
            foreach ($form_groups as $form_group) {
                $group = FormGroupService::create($form_group, $form->id);
                if(isset($form_group['form_fields'])){
                $form_fields = $form_group['form_fields'];

                foreach ($form_fields as $form_field) {
                    $field = FormFieldService::create($form_field, $group->id);
                    if(isset($form_field['options'])){
                    $options = $form_field['options'];

                    foreach ($options as $option) {
                        $new_option = OptionService::create($option);
                        $field->options()->attach($new_option->id);
                    }
                    }
                }
                } 
            }
            }
            DB::commit();
            return $this->sendResponse('تمت الإضافة بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }
}
