<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserVolunteerStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use App\Models\UserTeam;
use App\Models\UserVolunteerYear;

/**
 * Class HomeService
 * @package App\Services
 */
class HomeService
{
    public static function getMobileHome($request,  $user_id)
    {
        $data = [];

        $user_team = UserTeam::where('user_id', $user_id)->orderBy('created_at', 'DESC')->first();

        if(isset($user_team)) {

            $data['total_activities'] = Activity::where(' team_id', $user_team->team_id)->count();

            $data['todo_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::ToDo)->count();

            $data['doing_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::Doing)->count();

            $data['finish_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::Finish)->count();

            $data['cancel_activities'] = Activity::where('team_id', $user_team->team_id)
            ->where('status', ActivityStatusEnum::Cancel)->count();


            // $data['todo_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            // ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::ToDo)
            // ->select('tasks.id')->count();

            $data['doing_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::Doing)
            ->select('tasks.id')->count();

            $data['finish_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::Finish)
            ->select('tasks.id')->count();
        }

        return $data;
    }

}
