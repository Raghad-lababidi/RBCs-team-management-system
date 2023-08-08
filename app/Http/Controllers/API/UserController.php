<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Http\Requests\User\UpdatePhotoRequest;

class UserController extends Controller
{
    public function updatePhoto(UpdatePhotoRequest $request)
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
            $data['bouns'] = UserService::getBouns();
            $data['warnings'] = UserService::getWarnings();
            $data['documents'] = UserService::getDocuments();
            $data['honorings'] = UserService::getHonorings();

            return $this->sendResponse('',$data);
        } catch (Exception $e) {
            return $this->sendError('هناك  خطأ في جلب البيانات، الرجاء المحاولة مجددا', 500);
        }
    }

    public function getFilledForm(Request $request)
    {
        try {
            $filled_form = UserService::getFilledForm();
            
            return $this->sendResponse('', $filled_form );
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
