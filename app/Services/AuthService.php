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
        $result;

            if(Auth::guard('volunteer-api')->attempt($credentials))
            {
                $volunteer = Auth::guard('volunteer-api')->user();
               
                $data['token'] = $volunteer->createToken('MyApp', ['volunteer-api'])->plainTextToken;
                $data['role'] = $volunteer->getRoleNames();
                $result['data']=$data;

                if (!$data['token']){
                    $result['success']=false;
                    return $result;
                }

                if (isset($request->token)) {
                    $volunteer->fcm_token = $request->token;
                    $volunteer->save();
                }

                $volunteer->api_token = $data['token'];
                $result['success']=true;
                return $result;
            }
            $result['success']=false;
            return $result; 
    }

    public static function adminLogin($request)
    {
        $credentials = $request->only(['email', 'password']);
        $result;

            if(Auth::guard('admin-api')->attempt($credentials))
            {
                $admin = Auth::guard('admin-api')->user();
               
                $data['token'] = $admin->createToken('MyApp', ['admin-api'])->plainTextToken;
                $data['role'] = $admin->getRoleNames();
                $data['Permissions'] = $admin->getAllPermissions()->pluck('name');
                $result['data']=$data;

                if (!$data['token']){
                    $result['success']=false;
                    return $result;
                }

                $admin->api_token = $data['token'];
                $result['success']=true;
                return $result;
            }
            $result['success']=false;
            return $result; 
    }

    public static function logout()
    {  
        auth()->user()->tokens()->delete();
    }
}
