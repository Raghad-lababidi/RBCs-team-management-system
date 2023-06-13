<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Faculty;

class FacultySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Faculty::create([
        //     'id' => 0,
        //     'name' => 'الهندسة الميكانيكية',
        //     'join_date' => '2010-10-1',
        //     'university_id' => '1',
        // ]);

        Faculty::create([
            'id' => 1,
            'name' => 'معهد طبي',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 2,
            'name' => 'معهد تقاني',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 3,
            'name' => 'الهندسة المعلوماتية',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 4,
            'name' => 'الهندسة المدنية',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 5,
            'name' => 'كيمياء',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 6,
            'name' => 'هندسة الطاقة',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 7,
            'name' => 'صيدلة',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 8,
            'name' => 'هندسة الحواسيب',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 9,
            'name' => 'أدب إنكليزي',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 10,
            'name' => 'طب بشري',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 11,
            'name' => 'هندسة عمارة',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 12,
            'name' => 'طب أسنان',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 13,
            'name' => 'اقتصاد',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 14,
            'name' => 'فيزياء',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 15,
            'name' => 'السنة التحضيرية',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);

        Faculty::create([
            'id' => 16,
            'name' => 'هندسة الإلكترونيات',
            'join_date' => '2010-10-1',
            'university_id' => '1',
        ]);
    }
}
