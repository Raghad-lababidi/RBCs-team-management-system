<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Enums\TeamStatusEnum;
use App\Enums\UserTeamStatusEnum;
use App\Models\Activity;
use App\Models\User;
use App\Models\UserTeam;
use Carbon\Carbon;

/**
 * Class ActivityService
 * @package App\Services
 */
class ActivityService
{
    public static function create($request, $leader_id)
    {
        $leader_name = User::where('id', $leader_id)->select('id', 'ar_full_name')->first();

        $team = UserTeam::where('team_id', $request->team_id)->where('user_id', $leader_id)->first();

        if($team->is_leader == 0) {
            return false;
        }

        Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'expected_start_date' => $request->expected_start_date,
            'expected_end_date' => $request->expected_end_date,
            'status' => ActivityStatusEnum::ToDo,
            'team_id' => $request->team_id,
        ]);

        /*--------------------------- Notification ---------------------------*/
        $member_ids = UserTeam::where('team_id', $request->team_id)->where('user_id', '!=', $leader_id)->select('user_id')->get();
        
        if(isset($member_ids)) {
            
            $users = User::whereIn('id', $member_ids)->select('id', 'fcm_token')->get();

            $notification_title = "وظيفة جديدة";
            $notification_body = " قام قائد فريق ".$leader_name->ar_full_name." بإضافة وظيفة جديدة ";
    
            $additional_data['action'] = "activity"; 
    
            // Send notification to team members
            NotificationService::sendToSomeUsers($users, $notification_title, $notification_body, $additional_data);
        }

        return true;
    }
    
    public static function all($request, $user_id)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $user_team = UserTeam::where('users_teams.status', UserTeamStatusEnum::Active)->where('user_id', $user_id)->orderBy('created_at', 'DESC')->first();

        $activities = Activity::where('team_id', $user_team->team_id)->with('tasks', 'tasks.user')->orderBy('expected_start_date', 'DESC');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $activities->where('title', 'LIKE', '%' . $search_keyword . '%');
        }

        $data = $activities->paginate($per_page);

        return $data;
    }

    public static function updateStatus($activity_id, $new_status)
    {
        $activity = Activity::where('id', $activity_id)->first();

        $activity->status = ActivityStatusEnum::getStatus($new_status);
        
        $activity->save();

        return [];
    }

    public static function delete($activity_id)
    {
        $activity = Activity::where('id', $activity_id)->first();
        
        $activity->tasks()->delete();
        $activity->delete();

        return [];
    }

    public static function completeActivity($activity_id)
    {
        $leader = auth()->user();

        $activity = Activity::where('id', $activity_id)->first();

        $activity->status = ActivityStatusEnum::Finish;
        $activity->actual_end_date = Carbon::now();
        $activity->save();

        /*--------------------------- Notification ---------------------------*/
        $member_ids = UserTeam::where('team_id', $activity->team_id)->where('user_id', '!=', $leader->id)->select('user_id')->get();
        
        if(isset($member_ids)) {
           
            $users = User::whereIn('id', $member_ids)->select('id', 'fcm_token')->get();

            $notification_title = "إتمام وظيفة";
            $notification_body = " قام قائد فريق ".$leader->ar_full_name." بإتمام الوظيفة  ";
    
            $additional_data['action'] = "activity"; 
    
            // Send notification to team members
            NotificationService::sendToSomeUsers($users, $notification_title, $notification_body, $additional_data);
        }

        return true;
    }
}
