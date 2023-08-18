<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\TeamStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use App\Models\User;
use App\Models\UserTeam;
use App\Models\Team;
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

        $team = Team::where('id', $request->team_id)->first();

        if($team->status == TeamStatusEnum::UnActive) {
            return "unactive";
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
    
            $action = "activity";
            $additional_data['action'] = $action; 
    
            // Send notification to team members
            NotificationService::sendToSomeUsers($users, $notification_title, $notification_body, $action, $additional_data);
        }

        return "add_done";
    }
    
    public static function all($request, $team_id)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $activities = Activity::where('team_id', $team_id)->with('tasks', 'tasks.user')->orderBy('expected_start_date', 'DESC');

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

        $tasks_to_do = Task::where('activity_id', $activity_id)->where('status', TaskStatusEnum::ToDo)->first();

        $tasks_doing = Task::where('activity_id', $activity_id)->where('status', TaskStatusEnum::Doing)->first();

        if(isset($tasks_to_do) || isset($tasks_doing)) {
            return 0;
        }

        $activity->status = ActivityStatusEnum::Finish;
        $activity->actual_end_date = Carbon::now();
        $activity->save();

        /*--------------------------- Notification ---------------------------*/
        $member_ids = UserTeam::where('team_id', $activity->team_id)->where('user_id', '!=', $leader->id)->select('user_id')->get();
        
        if(isset($member_ids)) {
           
            $users = User::whereIn('id', $member_ids)->select('id', 'fcm_token')->get();

            $notification_title = "إتمام وظيفة";
            $notification_body = " قام قائد فريق ".$leader->ar_full_name." بإتمام الوظيفة  ";
    
            $action = "activity";
            $additional_data['action'] = $action; 
    
            // Send notification to team members
            NotificationService::sendToSomeUsers($users, $notification_title, $notification_body, $action, $additional_data);
        }

        return true;
    }
}
