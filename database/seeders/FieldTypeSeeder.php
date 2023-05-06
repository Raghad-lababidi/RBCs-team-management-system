<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FieldType;

class FieldTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FieldType::create([
            'name' => 'Text',
        ]);

        FieldType::create([
            'name' => 'Check Box',
        ]);

        FieldType::create([
            'name' => ' Radio Button',
        ]);

        FieldType::create([
            'name' => ' Number ',
        ]);

        FieldType::create([
            'name' => ' DateTime ',
        ]);

        FieldType::create([
            'name' => ' Text Area ',
        ]);

        FieldType::create([
            'name' => ' Item Choice ',
        ]);
    }
}
