<?php

namespace App\Http\Controllers\API\Form;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Form\FormService;

use App\Http\Requests\Form\ShowFormRequest;

class FormController extends Controller
{
    public function getCertificateForm(Request $request)
    {
        try {
            $forms = FormService::getFormByType($request->id);

            return $this->sendResponse('', $forms);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function showForm(ShowFormRequest $request)
    {
        try {
            $form = FormService::getForm($request->id);
            if(isset($form)){
            $is_expierd=FormService::formExpired($form);

            if($is_expierd)
              return $this->sendResponse('الاستبيان مغلق');
            }

            return $this->sendResponse('', $form);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function showForms(Request $request)
    {
        try {
            $forms = FormService::getForms($request);

            return $this->sendResponse('', $forms);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
