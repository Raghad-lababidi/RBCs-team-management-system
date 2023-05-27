<?php

namespace App\Services;
use App\Models\User;
use App\Models\UserTeam;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Services\FileService;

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
                $new_profile_image = FileService::update_file($request->file('image'), $old_profile_image, 'images/profile');
                $user->personal_image = $new_profile_image;
            } else {
                $new_profile_image = FileService::upload_file($request->file('image'), 'images/profile');
                $user->personal_image = $new_profile_image;
            }
        }
        $user->save();

        return [];
    }

    public static function getInfo()
    {
        $data=[];
        $user=Auth::user();
        $data['user'] = User::select('id','uuid','ar_full_name','personal_image')->where('id', $user->id)
        ->withCount('warnings','documents')->first();
        $data['position'] = UserTeam::select('is_leader')->where('user_id', $user->id)->latest()->first();
        $data['role'] = $user->getRoleNames();

        return $data;
    }

    public static function getWarnings()
    {
        $warnings =Auth::user()->warnings;

        return $warnings;
    }

   public static function getHonorings()
    {
        $honorings =Auth::user()->honorings;

        return $honorings;
    }

    public static function getDocuments()
    {
        $documents =Auth::user()->documents;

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
