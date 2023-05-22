<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;

class UserController extends Controller
{
    public function updatePhoto(Request $request)
    {
        try {
            $success = UserService::updatePhoto($request);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

    public function getProfile(Request $request)
    {
        try {
           $data=[];
            $data['information'] = UserService::getInfo();
            $data['warnings'] = UserService::getwarnings();
            $data['documents'] = UserService::getdocuments();
            $data['bouns'] = UserService::getBouns();

            return $this->sendResponse('',$data);
        } catch (Exception $e) {
            return $this->sendError('هناك  خطأ في جلب البيانات، الرجاء المحاولة مجددا', 500);
        }
    }
}
