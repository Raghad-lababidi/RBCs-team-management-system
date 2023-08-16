<?php

namespace Database\Seeders;

use App\Models\Warning;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class WarningSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Warning::create([
            'reason' => "التأخر عن تسليم التاسكات",
            'description' => "تم التأخر عن تسليم المهام بشكل ",
            // 'date' => 2023-5-1,
            // 'type' => ,
            'user_id' => 2,
        ]);
    }
}
