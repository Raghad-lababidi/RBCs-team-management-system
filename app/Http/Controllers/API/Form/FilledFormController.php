<?php

namespace App\Http\Controllers\API\Form;

use App\Http\Controllers\Controller;
use App\Models\Form;
use Illuminate\Http\Request;
use App\Services\Form\FilledFormService;
use App\Services\Form\FilledFormFieldService;
use Illuminate\Support\Facades\DB;

class FilledFormController extends Controller
{
    public function create(Request $request)
    {
        try {
            DB::beginTransaction();

            // $form = Form::join('field_types', 'field_types.id', '=', 'forms.form_type_id')->where('forms.id', $request->form_id)->first();
            // if($form->name == "طلب تجميد") {
            //     //
            // }

            $filled_form = FilledFormService::create($request);
            if(isset($request->fields)){
            $fields = json_decode($request->fields);
            
            foreach ($fields as $field) {
                $filled_field = FilledFormFieldService::create($field, $filled_form->id);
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
