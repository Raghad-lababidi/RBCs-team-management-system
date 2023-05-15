<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Models\Activity;
use App\Models\UserTeam;

/**
 * Class ActivityService
 * @package App\Services
 */
class ActivityService
{
    public static function create($request)
    {
        Activity::create([
            'title' => $request->title,
            'description' => $request->description,
            'expected_start_date' => $request->expected_start_date,
            'expected_end_date' => $request->expected_end_date,
            'status' => ActivityStatusEnum::ToDo,
            'team_id' => $request->team_id,
        ]);

        return [];
    }
    
    public static function all($request, $user_id)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $user_team = UserTeam::where('user_id', $user_id)->orderBy('created_at', 'DESC')->first();

        $activities = Activity::where('team_id', $user_team->team_id)->with('tasks');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $activities->where('title', 'LIKE', '%' . $search_keyword . '%');
        }

        $data = $activities->paginate($per_page);

        return $data;
    }

    public static function updateStatus($request)
    {
        $activity = Activity::where('id', $request->activity_id)->first();

        $activity->status = ActivityStatusEnum::getStatus($request->new_status);
        
        $activity->save();

        return [];
    }
}
