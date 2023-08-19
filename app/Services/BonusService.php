<?php

namespace App\Services;

use App\Models\Task;
use App\Models\User;
use App\Models\UserTeam;

/**
 * Class BonusService
 * @package App\Services
 */
class BonusService
{
    public static function give($request)
    {
        $taske = Task::where('id', $request->task_id)->first();

        if($taske->give_point) {
            return false;
        }

        $leader_name = auth()->user()->ar_full_name;

        $user_team = UserTeam::where('user_id', $request->user_id)->where('team_id', $request->team_id)->first();
        $user_team->points_count += 1;

        $taske->give_point = true;

        $taske->save();
        $user_team->save();
        
        /*--------------------------- Notification ---------------------------*/
        $user = User::where('id', $request->user_id)->select('id', 'fcm_token')->get();

        $notification_title = "نقطة جديدة بحوزتك! ";
        $notification_body = " قام قائد فريق ".$leader_name." بمنحك نقطة ";

        $action = "profile";
        $additional_data['action'] = $action;

        // Send notification to specific member of team
        NotificationService::sendToSomeUsers($user, $notification_title, $notification_body, $action, $additional_data);

        return true;
    }
}
