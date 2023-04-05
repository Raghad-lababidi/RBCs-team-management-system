<?php

namespace App\Http\Controllers\Auth\Volunteer;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use App\Http\Controllers\Controller;
use App\Models\User;


class AuthController extends Controller
{

    public function login(LoginRequest $request)
    {
        try {
        $credentials = $request->only(['email', 'password']);

            if(Auth::guard('volunteer-api')->attempt($credentials))
            {
                
                $volunteer = Auth::guard('volunteer-api')->user();
               
                $data['token'] = $volunteer->createToken('MyApp', ['volunteer-api'])->plainTextToken;

                if (!$data['token'])
                    return $this->sendError( 'The login information is incorrect',401);

                $volunteer->api_token = $data['token'];
    
               
               return $this->sendResponse('login successfully',$data);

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
