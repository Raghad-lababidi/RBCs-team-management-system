<?php

namespace App\Services;

use App\Enums\ActivityStatusEnum;
use App\Models\Activity;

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
}
