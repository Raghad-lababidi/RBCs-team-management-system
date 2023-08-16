<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\VolunteerYear;
use App\Models\User;
use App\Models\UserVolunteerYear;
use App\Enums\UserVolunteerStatusEnum;

class SecondSemesterVolunteerYear extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'volunteerYear:second-semester';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create a second semester of volunteer year, in 15-2 every year';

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
        $year = [
            'first_year' => Carbon::now()->subYear()->format('Y'),
            'second_year' => Carbon::now()->format('Y'),
        ];

        $academic_year = json_encode($year);

        VolunteerYear::create([
            'academic_year' => $academic_year,
            'semester' => 2,
        ]);

        $users = User::all();

        foreach ($users as $user) {

            if ($user->status == UserVolunteerStatusEnum::UnActive) {
                $new_volunteer_status = UserVolunteerStatusEnum::Active;
                $user->status = $new_volunteer_status;
            } else if ($user->status == UserVolunteerStatusEnum::Active) {
                $new_volunteer_status = UserVolunteerStatusEnum::Active;
            } else if ($user->status == UserVolunteerStatusEnum::Leaved) {
                return 0;
            }

            UserVolunteerYear::create([
                'user_id' => $user->id,
                'volunteer_year_id' => $new_volunteer_year->id,
                'status' => $new_volunteer_status,
            ]);
        }
        
        $this->info('Volunteer Year added successfully.');
    }
}
