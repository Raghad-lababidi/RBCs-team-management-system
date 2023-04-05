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
            $success = AuthService::adminLogin($request);

            if(!$success)
                return $this->sendError( 'The login information is incorrect',401);
                
            return $this->sendResponse('login successfully',$data);
        
        } catch (\Exception $ex) {
            return $this->sendError( $ex->getMessage(),$ex->getCode());
        }

        return $this->sendError( 'The login information is incorrect',401);
    }

    public function logout()
    {  
        $success = AuthService::logout();
        return $this->sendResponse('Logged out successfully');
    }
 }


