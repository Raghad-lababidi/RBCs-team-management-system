<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\FormType;

class FormTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        FormType::create([
            'name' => 'طلب تطوع',
        ]);

        FormType::create([
            'name' => 'طلب تجميد',
        ]);

        FormType::create([
            'name' => 'طلب مغادرة',
        ]);

        FormType::create([
            'name' => 'طلب شهادة تطوع',
        ]);

        FormType::create([
            'name' => 'طلب شهادة خبرة',
        ]);

        FormType::create([
            'name' => 'طلب رسالة توصية',
        ]);

        FormType::create([
            'name' => 'تقييم',
        ]);

        FormType::create([
            'name' => 'ترشيح',
        ]);

        FormType::create([
            'name' => 'طلب انضمام',
        ]);
    }
}
