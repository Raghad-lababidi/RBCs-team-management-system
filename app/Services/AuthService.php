<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;

/**
 * Class DepartmentService
 * @package App\Services
 */
class AuthService
{
    public static function volunteerLogin($request)
    {
        $credentials = $request->only(['email', 'password']);

            if(Auth::guard('volunteer-api')->attempt($credentials))
            {
                $volunteer = Auth::guard('volunteer-api')->user();
               
                $data['token'] = $volunteer->createToken('MyApp', ['volunteer-api'])->plainTextToken;

                if (!$data['token'])
                    return false;

                $volunteer->api_token = $data['token'];
    
               return true; 
            }
        return false;
    }

    public static function adminLogin($request)
    {
        $credentials = $request->only(['email', 'password']);

            if(Auth::guard('admin-api')->attempt($credentials))
            {
                $admin = Auth::guard('admin-api')->user();
               
                $data['token'] = $admin->createToken('MyApp', ['admin-api'])->plainTextToken;

                if (!$data['token'])
                    return false;

                $admin->api_token = $data['token'];

               return true;
            }
        return false; 
    }

    public static function logout()
    {  
        auth()->user()->tokens()->delete();
        return true;
    }
}
