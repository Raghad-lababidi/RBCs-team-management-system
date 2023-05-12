<?php

namespace App\Services;

use App\Models\UserTeam;

/**
 * Class BonusService
 * @package App\Services
 */
class BonusService
{
    public static function give($request)
    {
        $user_team = UserTeam::where('user_id', $request->user_id)->where('team_id', $request->team_id)->first();

        $user_team->points_count += 1;

        $user_team->save();
        
        return [];
    }
}
