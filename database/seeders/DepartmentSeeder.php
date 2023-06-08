<?php

namespace Database\Seeders;

use App\Models\Department;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepartmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Department::create([
            'name' => 'التصميم',
            'created_date' => '2010-9-15',
        ]);

        Department::create([
            'name' => 'موارد بشرية',
            'created_date' => '2010-9-15',
        ]);

        Department::create([
            'name' => 'المعلوماتية',
            'created_date' => '2010-9-15',
        ]);

        Department::create([
            'name' => 'التواصل',
            'created_date' => '2010-9-15',
        ]);

        Department::create([
            'name' => 'العلاقات العامة',
            'created_date' => '2010-9-15',
        ]);
    }
}
