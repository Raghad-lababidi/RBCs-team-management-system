<?php

namespace App\Console\Commands;

use App\Enums\ActivityStatusEnum;
use App\Enums\TaskStatusEnum;
use App\Models\Activity;
use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Console\Command;

class StartActivity extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'first-task:start';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Start Task';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        $activities = Activity::where('status', ActivityStatusEnum::ToDo)->get();

        foreach($activities as $activity) {
            $today = Carbon::today();
            $today = Carbon::parse($today)->format('Y-m-d');
            if($activity->expected_start_date == $today) {
                $activity->status = ActivityStatusEnum::Doing;
                
                $task = Task::where('activity_id', $activity->id)->where('status', TaskStatusEnum::ToDo)->first();

                if(isset($task)) {
                    $task->status = TaskStatusEnum::Doing;
                    $task->save();
                }

                $activity->save();
            }
        }
        return "dfn";
    }
}
