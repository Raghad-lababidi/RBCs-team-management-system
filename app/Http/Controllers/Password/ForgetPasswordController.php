<?php

namespace App\Http\Controllers\Password;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\Auth\ForgetPasswordRequest;
use App\Notifications\ResetPasswordVerificationNotification;
use App\Models\User;

class ForgetPasswordController extends Controller
{
    public function forgetPassword(ForgetPasswordRequest $request){
        try {

            $input =$request->only('email');
            $user = User::where('email',$input)->first();
            $user->notify(new ResetPasswordVerificationNotification());
            return $this->sendResponse('تم إرسال رمز التحقق إلى البريد الإلكتروني الخاص بك');
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ ، الرجاء المحاولة مجدداً ', 500);
        }

    }
}
