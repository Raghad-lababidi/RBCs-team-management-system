<?php

namespace App\Http\Controllers\Dashboard\Form;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\Form\FieldTypeService;

class FieldTypeController extends Controller
{
    public function all(Request $request)
    {
        try {
            $success = FieldTypeService::all($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
