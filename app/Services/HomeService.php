<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Enums\TaskStatusEnum;
use App\Enums\UserVolunteerStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use App\Models\Team;
use App\Models\UserTeam;
use App\Models\UserVolunteerYear;
use Carbon\Carbon;

/**
 * Class HomeService
 * @package App\Services
 */
class HomeService
{
    public static function getMobileHome($request,  $user_id)
    {
        $data = [];

        $year = date('Y');

      return  $user_team = Team::whereRaw("JSON_EXTRACT(academic_year, '$.first_year') =".$year)
        ->orWhereRaw("JSON_EXTRACT(academic_year, '$.second_year') =".$year)->orderBy('created_at', 'DESC')
        ->with(['users' => function($query) use ($user_id) { 
            $query->where('user_id', $user_id);
        }])->with('subject')->first();

        if(!isset($user_team)) {
            return false;
        }

        $data['subject_name'] = $user_team->subject->name;
        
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

            $data['doing_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::Doing)
            ->join('users', 'users.id', '=', 'tasks.user_id')
            ->select('tasks.id', 'activities.id', 'users.ar_full_name', 'activities.title', 'tasks.type')->get();

            $data['finish_tasks'] = Task::join('activities', 'tasks.activity_id', '=', 'activities.id')
            ->where('activities.team_id', $user_team->team_id)->where('tasks.status', TaskStatusEnum::Finish)
            ->join('users', 'users.id', '=', 'tasks.user_id')
            ->select('tasks.id', 'activities.id', 'users.ar_full_name', 'activities.title', 'tasks.type')->get();
        }

        return $data;
    }

}
