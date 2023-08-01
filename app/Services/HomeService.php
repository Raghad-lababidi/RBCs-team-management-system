<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\TeamStatusEnum;
use App\Enums\UserTeamStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use App\Models\UserTeam;

/**
 * Class HomeService
 * @package App\Services
 */
class HomeService
{
    public static function getMobileHome($request,  $user_id)
    {
        $data = [];

        $user_team = UserTeam::where('user_id', $user_id)//->where('users_teams.status', UserTeamStatusEnum::Active)
        ->join('teams', 'teams.id', '=', 'users_teams.team_id')//->where('teams.status', TeamStatusEnum::Active)
        ->join('subjects', 'subjects.id', '=', 'teams.subject_id')->orderBy('teams.created_at', 'DESC')
        ->select('teams.id as team_id', 'subjects.name as subject_name')
        ->first();

        if(!isset($user_team)) {
            return false;
        }

        $data['team_id'] = $user_team->team_id;
        $data['subject_name'] = $user_team->subject_name;
        
        if(isset($user_team)) {

            $data['total_activities'] = Activity::where('team_id', $user_team->team_id)->count();

            $data['todo_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::ToDo)->count();

            $data['doing_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::Doing)->count();

            $data['finish_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::Finish)->count();

            $data['cancel_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::Cancel)->count();

            $data['pending_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::ToDo)
            ->leftjoin('users', 'users.id', '=', 'tasks.user_id')
            ->select('tasks.id', 'activities.id as activity_id', 'users.id as user_id', 'users.ar_full_name as user_name', 'activities.title as activity_title', 'tasks.type as task_type', 'tasks.status')->get();

            $data['doing_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::Doing)
            ->leftjoin('users', 'users.id', '=', 'tasks.user_id')
            ->select('tasks.id', 'activities.id as activity_id', 'users.id as user_id', 'users.ar_full_name as user_name', 'activities.title as activity_title', 'tasks.type as task_type', 'tasks.status')->get();

            $data['finish_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::Finish)
            ->leftjoin('users', 'users.id', '=', 'tasks.user_id')
            ->select('tasks.id', 'activities.id as activity_id', 'users.id as user_id', 'users.ar_full_name as user_name', 'activities.title as activity_title', 'tasks.type as task_type', 'tasks.status')->get();
        }

        return $data;
    }

}
