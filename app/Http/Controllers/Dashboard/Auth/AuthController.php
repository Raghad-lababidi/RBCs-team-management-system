<?php

namespace App\Http\Controllers\Dashboard\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Services\AuthService;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {
        try {
            $result = AuthService::adminLogin($request);

            if(!$result['success'])
                return $this->sendError( ' معلومات الدخول غير صحيجة ، الرجاء المحاولة مجدداً',401);
                
            return $this->sendResponse('تم تسجيل الدخول بنجاح',$result['data']);
        
        } catch (\Exception $ex) {
            return $this->sendError( $ex->getMessage(),$ex->getCode());
        }

        return $this->sendError( 'معلومات الدخول غير صحيجة ، الرجاء المحاولة مجدداً',401);
    }

    public function logout()
    {  
        AuthService::logout();
        return $this->sendResponse('تم تسجيل الخروج بنجاح');
    }
 }


