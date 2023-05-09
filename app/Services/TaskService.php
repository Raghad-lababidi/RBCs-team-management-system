<?php

namespace App\Services;

use App\Enums\TaskStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use Carbon\Carbon;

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
            $expected_start_date = $activity->expected_start_date;
        } else {
            $task = Task::where('index', $request->index - 1)->first();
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
            'user_id' => isset($request->user_id)? $request->user_id : null,
        ]);

        return [];
    } 

    public static function updateStatus($request)
    {
        $task = Task::where('id', $request->task_id)->first();

        $task->status = TaskStatusEnum::getStatus($request->new_status);
        
        $task->save();

        return [];
    }

}
