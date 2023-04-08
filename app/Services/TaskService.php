<?php

namespace App\Services;

use App\Enums\TaskStatusEnum;
use App\Models\Activity;
use App\Models\Task;

/**
 * Class TaskService
 * @package App\Services
 */
class TaskService
{
    public static function create($request)
    {
        $activity = Activity::where('id', $request->activity_id)->first();

        if($request->index == 0) {
            $expected_start_date = $activity->actual_start_date;
        } else {
            $task = Task::where('index', $request->index - 1)->first();
            $expected_start_date = isset($task->actual_end_date)? $task->actual_end_date : null;
        }

        Task::create([
            'index' => $request->index,
            'type' => $request->type,
            'expected_start_date' => $expected_start_date,
            'days_needed_count' => $request->days_needed_count,
            'expected_end_date' => $request->expected_start_date + $request->days_needed_count,
            'note' => isset($request->note)? $request->note : null,
            'status' => TaskStatusEnum::ToDo,
            'activity_id' => $request->activity_id,
            'user_id' => isset($request->user_id)? $request->user_id : null,
        ]);

        return [];
    } 

}
