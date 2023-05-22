<?php

namespace App\Services;
use App\Models\User;
use App\Models\UserTeam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Services\ImageService;

/**
 * Class UserService
 * @package App\Services
 */
class UserService
{

    public static function updatePhoto($request)
    {
        $user =Auth::user();

        if (isset($request->image)) {
            $old_profile_image = $user->personal_image;
            if ($user->personal_image!= null) {
                $new_profile_image = ImageService::update_image($request->file('image'), $old_profile_image, 'images/Profile');
                $user->personal_image = $new_profile_image;
            } else {
                $new_profile_image = ImageService::upload_image($request->file('image'), 'images/Profile');
                $user->personal_image = $new_profile_image;
            }
        }

        return [];
    }

    public static function getInfo()
    {
        $user_id =Auth::user()->id;
        $user = User::select('id','uuid','ar_full_name','personal_image')->where('id', $user_id)->first();

        return $user;
    }

    public static function getWarnings()
    {
        $warnings =Auth::user()->warnings();

        return $warnings;
    }


    public static function getDocuments()
    {
        $documents =Auth::user()->documents();

        return $documents;
    }
    public static function getBouns()
    {
        $bonus=0;
        $user_id =Auth::user()->id;
        $user_teams = UserTeam::where('user_id', $user_id)->get();
        foreach( $user_teams as $team){
          $bonus += $team->points_count;
        }

        return $bonus;
    }
}
