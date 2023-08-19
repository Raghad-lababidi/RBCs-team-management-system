<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use App\Models\UserTeam;
use App\Enums\UserTeamStatusEnum;

/**
 * Class DepartmentService
 * @package App\Services
 */
class AuthService
{
    public static function volunteerLogin($request)
    {
        $result = [];

        $credentials = $request->only(['email', 'password']);

        if (Auth::guard('volunteer-api')->attempt($credentials)) {
            $volunteer = Auth::guard('volunteer-api')->user();

            $data['token'] = $volunteer->createToken('MyApp', ['volunteer-api'])->plainTextToken;
            // $data['role'] = $volunteer->getRoleNames();
            $user_team = UserTeam::where('user_id', $volunteer->id)->join('teams', 'teams.id', '=', 'users_teams.team_id')
            ->orderBy('teams.created_at', 'DESC')->first();

            if(isset($user_team->is_leader) && $user_team->is_leader == UserTeamStatusEnum::Active) {
                $data['role'] = ["كرية", "قائد فريق"];
            }else {
                $data['role'] = ["كرية"];
            }

            $data['id'] = $volunteer->id;

            // $data['role'] = ["كرية", "قائد فريق"];
            $result['data'] = $data;

            if (!$data['token']) {
                $result['success'] = false;
                return $result;
            }

            if (isset($request->token)) {
                $volunteer->fcm_token = $request->token;
                $volunteer->save();
            }

            $volunteer->api_token = $data['token'];
            $result['success'] = true;
            return $result;
        }
        $result['success'] = false;
        return $result;
    }

    public static function adminLogin($request)
    {
        $credentials = $request->only(['email', 'password']);
        $result;

        if (Auth::guard('admin-api')->attempt($credentials)) {
            $admin = Auth::guard('admin-api')->user();

            $data['token'] = $admin->createToken('MyApp', ['admin-api'])->plainTextToken;
            $data['role'] = $admin->getRoleNames();
            $data['Permissions'] = $admin->getAllPermissions()->pluck('name');
            $result['data'] = $data;

            if (!$data['token']) {
                $result['success'] = false;
                return $result;
            }

            $admin->api_token = $data['token'];
            $result['success'] = true;
            return $result;
        }
        $result['success'] = false;
        return $result;
    }

    public static function logout()
    {
        auth()->user()->tokens()->delete();
    }
}
