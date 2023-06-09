<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Unit::create([
            'name' => 'الشهادات',
            'department_id' => 2,
        ]);
        
        Unit::create([
            'name' => 'التدريب',
            'department_id' => 2,
        ]);

        Unit::create([
            'name' => 'إدارة الكليات',
            'department_id' => 2,
        ]);

        Unit::create([
            'name' => 'التحفيز',
            'department_id' => 2,
        ]);
    }
}
