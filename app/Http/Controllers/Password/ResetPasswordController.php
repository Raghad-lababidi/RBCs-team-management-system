<?php

namespace App\Http\Controllers\Password;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Http\Requests\Auth\OtpCheckRequest;
use App\Http\Requests\Auth\ChangePasswordRequest;
use App\Services\PasswordService;
use Otp;


class ResetPasswordController extends Controller
{
    private $otp;

    public function __construct(){
        $this->otp = new Otp;
    }

    public function passwordReset(ResetPasswordRequest $request){
        try {
            PasswordService::reset($request->email,$request->password);
            //$user->tokens()->delete();
            return $this->sendResponse('تم إعادة تعيين كلمة السر بنجاح');
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ ، الرجاء المحاولة مجدداً ', 500);
        }

    }

    
    public function otpCheck(OtpCheckRequest $request){
        try {
            $otp2 =$this->otp->validate($request->email,$request->otp);
            if(!$otp2->status){
                return $this->sendError( 'رمز التحقق غير صحيح ، الرجاء المحاولة مجدداً',401);
            }
            return $this->sendResponse('رمز التحقق  صحيح');
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ ، الرجاء المحاولة مجدداً ', 500);
        }

    }

    public function change(ChangePasswordRequest $request){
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
