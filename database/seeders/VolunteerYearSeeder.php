<?php

namespace Database\Seeders;

use App\Models\VolunteerYear;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class VolunteerYearSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $years = [];

        $years = [
            'first_year' => "2016",
            'second_year' => "2017",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);

        $years = [
            'first_year' => "2017",
            'second_year' => "2018",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);

        $years = [
            'first_year' => "2018",
            'second_year' => "2019",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);

        $years = [
            'first_year' => "2019",
            'second_year' => "2020",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);

        $years = [
            'first_year' => "2020",
            'second_year' => "2021",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);

        $years = [
            'first_year' => "2021",
            'second_year' => "2022",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);

        $years = [
            'first_year' => "2022",
            'second_year' => "2023",
        ];

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 1,
        ]);

        VolunteerYear::create([
            'academic_year' => json_encode($years),
            'semester' => 2,
        ]);
    }
}
