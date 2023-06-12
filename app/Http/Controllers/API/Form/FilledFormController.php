<?php

namespace App\Http\Controllers\API\Form;

use App\Http\Controllers\Controller;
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
