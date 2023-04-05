<?php

namespace App\Http\Controllers\Auth\Admin;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;

class AuthController extends Controller
{
    public function login(LoginRequest $request)
    {

        try {
        $credentials = $request->only(['email', 'password']);

            if(Auth::guard('admin-api')->attempt($credentials))
            {
                
                $admin = Auth::guard('admin-api')->user();
               
                $data['token'] = $admin->createToken('MyApp', ['admin-api'])->plainTextToken;

                if (!$data['token'])
                    return $this->sendError( 'The login information is incorrect',401);

                $admin->api_token = $data['token'];
    
               
               return $this->sendResponse('Login successfully',$data);

            }
        } catch (\Exception $ex) {
            return $this->sendError( $ex->getMessage(),$ex->getCode());
        }

        return $this->sendError( 'The login information is incorrect',401);
    }

    public function logout(Request $request)
    {  
        auth()->user()->tokens()->delete();
        return $this->sendResponse('Logged out successfully');
    }
      
 }


