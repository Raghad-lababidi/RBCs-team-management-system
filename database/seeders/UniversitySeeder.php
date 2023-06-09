<?php

namespace Database\Seeders;

use App\Models\University;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UniversitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        University::create([
            'name' => 'جامعة دمشق',
            'city' => 'دمشق',
            'join_date' => '2010-9-15',
        ]);

        University::create([
            'name' => 'جامعة تشرين',
            'city' => 'اللاذقية',
            'join_date' => '2010-9-15',
        ]);

        University::create([
            'name' => 'جامعة البعث',
            'city' => 'حمص وحلب',
            'join_date' => '2010-9-15',
        ]);
    }
}
