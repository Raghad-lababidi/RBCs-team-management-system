<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Http\Requests\User\UpdatePhotoRequest;
use App\Services\PasswordService;
use App\Services\UserService;
use Illuminate\Http\Request;

class ProfileController extends Controller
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
            $user = auth()->user();
            $success = UserService::getProfile($user->id);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك  خطأ في جلب البيانات، الرجاء المحاولة مجددا', 500);
        }
    }

    public function changePassword(ChangePasswordRequest $request){
        try {
            $check_password = PasswordService::check($request->old_password);
            if(!$check_password){
                return $this->sendError( 'كلمة السر غير صحيحة ، الرجاء المحاولة مجدداً',401);
            }
            PasswordService::update($request->new_password);
            return $this->sendResponse('تم تغيير كلمة السر بنجاح');
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ ، الرجاء المحاولة مجدداً ', 500);
        }

    }
}
