<?php

namespace App\Http\Controllers\Dashboard\Form;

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
            $fields = $request->fields;
            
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
   
    public function show(Request $request)
    {
        try {
            $filled_form = FilledFormService::show($request->filled_id);
            return $this->sendResponse('',$filled_form);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function replies(Request $request)
    {
        try {
            $filled_forms = FilledFormService::replies($request);
            return $this->sendResponse('',$filled_forms);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function updateStatus(Request $request)
    {
        try {
            $success = FilledFormService::updateStatus($request);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

}
