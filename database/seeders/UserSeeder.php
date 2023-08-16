<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $university_start_date = [
            'first_year' => "2018",
            'second_year' => "2019",
        ];

        $graduation_date = [
            'first_year' => "2022",
            'second_year' => "2023",
        ];

        $volunteer_date =[
            'first_year' => "2018",
            'second_year' => "2019",
        ];

        User::create([
            'id' => 1,
            'uuid' => "11",
            'ar_full_name' => "نغم السعدي", 
            'en_full_name' => "nagham alsaade",
            'user_name' => "naghanm.alsaade",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "nagham@gmail.com",
            'mobile_phone' => "0988546267",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 2,
            'uuid' => "22",
            'ar_full_name' => "هبة الله هاشم", 
            'en_full_name' => "hiba hashem",
            'user_name' => "hiba.hashem",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "hashemhiba4@gmail.com",
            'mobile_phone' => "0998877834",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 3,
            'uuid' => "33",
            'ar_full_name' => "رغد أبو دقن", 
            'en_full_name' => "raghad abo daken",
            'user_name' => "raghad.daken",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "abraghad277@gmail.com",
            'mobile_phone' => "0951475632",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 4,
            'uuid' => "44",
            'ar_full_name' => "رغد لبابيدي", 
            'en_full_name' => "raghad lababidy",
            'user_name' => "raghad.lababidy",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "raghad5lababidi@gmail.com",
            'mobile_phone' => "0951475632",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 5,
            'uuid' => "55",
            'ar_full_name' => "تماضر الجباوي", 
            'en_full_name' => "tamador jebawi",
            'user_name' => "tamador.jebawi",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "tamador90aljbawi@gmail.com",
            'mobile_phone' => "0951475632",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $university_start_date = [
            'first_year' => "2017",
            'second_year' => "2018",
        ];

        $graduation_date = [
            'first_year' => "2021",
            'second_year' => "2022",
        ];

        $volunteer_date =[
            'first_year' => "2021",
            'second_year' => "2022",
        ];

        User::create([
            'id' => 6,
            'uuid' => "66",
            'ar_full_name' => "هاني عبد الله", 
            'en_full_name' => "hani aabdullah",
            'user_name' => "hani.aabdullah",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "hani@gmail.com",
            'mobile_phone' => "0985878658",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);
        
        User::create([
            'id' => 7,
            'uuid' => "77",
            'ar_full_name' => "رهف هاشم", 
            'en_full_name' => "rahaf hashem",
            'user_name' => "rahaf.hashem",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "rahaf@gmail.com",
            'mobile_phone' => "0952547563",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 8,
            'uuid' => "88",
            'ar_full_name' => "هديل السعدي", 
            'en_full_name' => "hadeel alsaade",
            'user_name' => "raghad.daken",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "haddel@gmail.com",
            'mobile_phone' => "0958231465",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 9,
            'uuid' => "99",
            'ar_full_name' => "مرح حبش", 
            'en_full_name' => "marah habash",
            'user_name' => "marah.habash",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "marahhabash@gmail.com",
            'mobile_phone' => "0985656564",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 10,
            'uuid' => "1010",
            'ar_full_name' => "تالا تميمي", 
            'en_full_name' => "tala tamimi",
            'user_name' => "tala.tamimi",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "talatamimi@gmail.com",
            'mobile_phone' => "0987878745",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $university_start_date = [
            'first_year' => "2016",
            'second_year' => "2017",
        ];

        $graduation_date = [
            'first_year' => "2020",
            'second_year' => "2021",
        ];

        $volunteer_date =[
            'first_year' => "2021",
            'second_year' => "2022",
        ];

        User::create([
            'id' => 11,
            'uuid' => "1111",
            'ar_full_name' => "يوسف هاشم", 
            'en_full_name' => "yousf hashem",
            'user_name' => "yousf.hashem",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "hashemyousf@gmail.com",
            'mobile_phone' => "0985463258",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);
        
        User::create([
            'id' => 12,
            'uuid' => "1212",
            'ar_full_name' => "هيثم عبدالله", 
            'en_full_name' => "haytham abdullah",
            'user_name' => "haytham.abdullah",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "abdullahhaytham@gmail.com",
            'mobile_phone' => "0952547563",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 13,
            'uuid' => "1313",
            'ar_full_name' => "لشر الخوجة", 
            'en_full_name' => "bsher alkhoja",
            'user_name' => "bsher.alkhoja",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "bsheralkhoja@gmail.com",
            'mobile_phone' => "0914523657",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 14,
            'uuid' => "1414",
            'ar_full_name' => "أحمد حسن", 
            'en_full_name' => "ahamd hasan",
            'user_name' => "marah.habash",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "ahamdhasan@gmail.com",
            'mobile_phone' => "0958456325",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 15,
            'uuid' => "1515",
            'ar_full_name' => "رولا سعد", 
            'en_full_name' => "rola saad",
            'user_name' => "rola.saad",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "rolasaad@gmail.com",
            'mobile_phone' => "0976859376",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        ///////////////////////////////////////////////////////////////////////////////////////////////////////////////////

        $university_start_date = [
            'first_year' => "2019",
            'second_year' => "2020",
        ];

        $graduation_date = [
            'first_year' => "2023",
            'second_year' => "2024",
        ];

        $volunteer_date =[
            'first_year' => "2019",
            'second_year' => "2020",
        ];

        User::create([
            'id' => 16,
            'uuid' => "1616",
            'ar_full_name' => "عبدالله هاشم", 
            'en_full_name' => "abduallh hashem",
            'user_name' => "abduallh.hashem",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "hashemabduallh@gmail.com",
            'mobile_phone' => "0971245232",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);
        
        User::create([
            'id' => 17,
            'uuid' => "1717",
            'ar_full_name' => "غادة محاحي", 
            'en_full_name' => "ghada mhahi",
            'user_name' => "ghada.mhahi",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "ghadamhahi@gmail.com",
            'mobile_phone' => "0947548762",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 18,
            'uuid' => "1818",
            'ar_full_name' => "حنان بيطار", 
            'en_full_name' => "hanan bitar",
            'user_name' => "hanan.bitar",
            'gender' => 0,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "hananbitar@gmail.com",
            'mobile_phone' => "0985632564",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 19,
            'uuid' => "1919",
            'ar_full_name' => "محمد علي", 
            'en_full_name' => "mahamad ali",
            'user_name' => "mahamad.ali",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "alimahamad@gmail.com",
            'mobile_phone' => "0965656365",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);

        User::create([
            'id' => 20,
            'uuid' => "2020",
            'ar_full_name' => "عمر فواخرجي", 
            'en_full_name' => "omar foakhrjy",
            'user_name' => "omar.foakhrjy",
            'gender' => 1,
            'personal_image' => "/files/profile_images/defualt_profile.png",
            'alternate_personal_image' => "/files/profile_images/defualt_profile.png",
            'university_start_date' => json_encode($university_start_date),
            'graduation_date' => json_encode($graduation_date),
            'volunteer_date' => json_encode($volunteer_date),
            'volunteer_semester' => 1,
            'email' => "omarfoakhrjy@gmail.com",
            'mobile_phone' => "09478546325",
            'facebook_account' => " https://facebook.com",
            'is_hold_volunteer_certificate' => 0,
            'skills_and_talents' => " ",
            'experiences' => " ",
            'password' => " ",
            'faculty_id' => 3,
            'status' => 1,
        ]);


    }
}
