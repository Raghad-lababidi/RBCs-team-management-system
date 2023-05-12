<?php

namespace App\Http\Controllers\API\Form;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\FormTypeService;

class FormTypeController extends Controller
{
    public function getCertificateType(Request $request)
    {
        try {
            $types = FormTypeService::getCertificateType();

            return $this->sendResponse('', $types);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
