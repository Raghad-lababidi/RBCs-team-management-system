<?php

namespace App\Services;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Hash;

/**
 * Class PasswordService
 * @package App\Services
 */
class PasswordService
{

    public static function update($password)
    {
        $user_id =Auth::user()->id;
        $user =User::where('id',$user_id) ->update(['password' => Hash::make($password)]);

        return [];
    }

    public static function check($password)
    {
        $user =Auth::user();
        if(Hash::check($password,$user->password)){
            return true;
        }
        return false;
    }

    public static function reset($email,$password)
    {
        $user =User::where('email',$email)->update(['password' => Hash::make($password)]);

        return [];
    }

}
