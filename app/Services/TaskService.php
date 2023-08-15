<?php

namespace App\Services;

use App\Enums\TaskStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use App\Models\User;
use App\Models\UserTeam;
use Carbon\Carbon;

/**
 * Class TaskService
 * @package App\Services
 */
class TaskService
{
    public static function create($request)
    {
        $leader_name = auth()->user()->ar_full_name; 

        $activity = Activity::where('id', $request->activity_id)->first();

        if($request->index == 1) {
            $expected_start_date = $activity->expected_start_date;
        } else {
            $task = Task::where('activity_id', $request->activity_id)->where('index', $request->index - 1)->first();
            $expected_start_date = isset($task->actual_end_date)? $task->actual_end_date : null;
        }

        Task::create([
            'index' => $request->index,
            'type' => $request->type,
            'expected_start_date' => $expected_start_date,
            'days_needed_count' => $request->days_needed_count,
            'expected_end_date' => isset($expected_start_date)? Carbon::createFromFormat('Y-m-d', $expected_start_date)->addDays($request->days_needed_count) : null,
            'note' => isset($request->note)? $request->note : null,
            'status' => TaskStatusEnum::ToDo,
            'activity_id' => $request->activity_id,
            'user_id' => $request->user_id,
        ]);

        /*--------------------------- Notification ---------------------------*/
        $additional_data = [];
        
        $user = User::where('id', $request->user_id)->select('id', 'fcm_token')->get();
        
        $notification_title = "مهمة جديدة لك!";
        $notification_body = " قام قائد فريق ".$leader_name." بإضافة مهمة جديدة لك ";

        $action = "activity";
        $additional_data['action'] = $action;
        
        // Send notification to specific member of team
        NotificationService::sendToSomeUsers($user, $notification_title, $notification_body, $action, $additional_data);

        return [];
    }

    public static function updateStatus($task_id, $new_status)
    {
        $task = Task::where('id', $task_id)->first();

        $task->status = TaskStatusEnum::getStatus($new_status);
        
        $task->save();

        return [];
    }

    public static function completeTask($user_id, $task_id, $note = null)
    {
        $task = Task::where('id', $task_id)->first();

        $user_name = User::where('id', $user_id)->first()->ar_full_name;

        $activity = Activity::where('id', $task->activity_id)->first();

        if($task->user_id != $user_id) {
            return false;
        }

        $task->status = TaskStatusEnum::Finish;
        $task->note = isset($note) ? $note : null;
        $task->actual_end_date = Carbon::now();
        
        $task->save();

        /*--------------------------- Notification ---------------------------*/
        $member_ids = UserTeam::where('team_id', $activity->team_id)->where('user_id', '!=', $user_id)->select('user_id')->get();
        
        if(isset($member_ids)) {
          
            $users = User::whereIn('id', $member_ids)->select('id', 'fcm_token')->get();
            
            $notification_title = "إتمام مهمة";
            $notification_body = " قام ".$user_name." بإتمام مهمته. ";
    
            $action = "activity"; 
            $additional_data['action'] = $action;

            // Send notification to team members
            NotificationService::sendToSomeUsers($users, $notification_title, $notification_body, $action, $additional_data);
        }

        return true;
    }

    public static function delete($task_id)
    {
        $task = Task::where('id', $task_id)->first();
        
        $task->delete();

        return [];
    }
}
