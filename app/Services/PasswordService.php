<?php

namespace App\Services;
use App\Models\User;

/**
 * Class PasswordService
 * @package App\Services
 */
class PasswordService
{

    public static function update($email,$password)
    {
        $user =User::where('email',$email)->update(['password' => Hash::make($password)]);

        return [];
    }

}
