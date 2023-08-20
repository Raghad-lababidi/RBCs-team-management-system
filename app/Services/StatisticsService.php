<?php

namespace App\Services;

use App\Enums\FilledFormStatusEnum;
use App\Enums\UserVolunteerStatusEnum;
use App\Models\Activity;
use App\Models\Faculty;
use App\Models\FilledForm;
use App\Models\Team;
use App\Models\User;
use Illuminate\Support\Facades\DB;

/**
 * Class StatisticsService
 * @package App\Services
 */
class StatisticsService
{
    /******************************عام******************************/
    public static function volunteersCount()
    {
        $users_count = User::get()->count();
        return $users_count;
    }

    public static function activeVolunteersCount()
    {
       $activ_volunteers = User::where('status', UserVolunteerStatusEnum::Active)->get()->count();
       return $activ_volunteers;
    }

    public static function facultiesCount()
    {
        $faculties_count = Faculty::get()->count();
        return $faculties_count;
    }

    public static function teamsCount()
    {
        $teams_count = Team::get()->count();
        return $teams_count;
    }

    // Chart
    public static function usersLastTenYears()
    {
        $users = [];

        $users = DB::table('users')
        ->select('volunteer_date', DB::raw('count(*) as volunteers_count'))
        ->groupBy('volunteer_date')
        ->orderBy('volunteer_date')->take(5)->get();
        
        foreach($users as $user) {
            $user->volunteer_date = json_decode($user->volunteer_date);
        }
        return $users;
    }

    /******************************مسؤول شهادات******************************/
    public static function acceptedCertificatesCount()
    {
        $accepted_certificates_count = FilledForm::where('filled_forms.status', FilledFormStatusEnum::Acceptable)
        ->join('forms', 'forms.id', '=', 'filled_forms.form_id')
        ->join('form_types', 'form_types.id', '=', 'forms.form_type_id')
        ->where('form_types.name', 'طلب شهادة تطوع')->select('filled_forms.id')
        ->get()->count();

        return $accepted_certificates_count;
    }

    public static function regictedCertificatesCount()
    {
        $rejected_certificates_count = FilledForm::where('filled_forms.status', FilledFormStatusEnum::Unacceptable)
        ->join('forms', 'forms.id', '=', 'filled_forms.form_id')
        ->join('form_types', 'form_types.id', '=', 'forms.form_type_id')
        ->where('form_types.name', 'طلب شهادة تطوع')->select('filled_forms.id')
        ->get()->count();

        return $rejected_certificates_count;
    }

    // Charts
    public static function certificatesCountInFaculties()
    {
        $accepted_certificates_count_is_single_faculty = DB::table('filled_forms')
        ->where('filled_forms.status', FilledFormStatusEnum::Acceptable)
        ->where('form_types.name', 'طلب شهادة تطوع')
        ->join('forms', 'forms.id', '=', 'filled_forms.form_id')
        ->join('form_types', 'form_types.id', '=', 'forms.form_type_id')
        ->join('users', 'filled_forms.user_id', '=', 'users.id')
        ->join('faculties', 'users.faculty_id', '=', 'faculties.id')
        ->select('faculties.id', 'faculties.name', DB::raw('count(*) as certificates_count'))
        ->groupBy('faculties.id', 'faculties.name')
        ->get();

        return $accepted_certificates_count_is_single_faculty;
    }

    /******************************مجلس دفعة******************************/
    public static function usersCountInGrourpOfFaculty($faculty_id, $group_first_year, $group_second_year)
    {
        $users_group['users_group'] = [];

        $volunteer = [
            'first_year' => $group_first_year,
            'second_year' => $group_second_year,
        ];

        $volunteer_date = json_encode($volunteer);

       return $faculty_users = User::whereJsonContains('university_start_date->first_year',  "2022")->where('faculty_id', $faculty_id)->get();

        foreach ($faculty_users as $user) {
        return    $user_first_year = $user->university_start_date->first_year;
            $user_second_year = $user->university_start_date->second_year;

            if($user_first_year == $group_first_year && $user_second_year == $group_second_year) {
                array_push($users_group, $user);
            }
        }

        return count($users_group);
    }

    public static function teamsCountInGrourOfFaculty($faculty_id, $group_first_year, $group_second_year)
    {
        $teams_group['teams_group'] = [];

        $faculty_teams = Team::join('subjects', 'subjects.faculty_id', '=', 'teams.subject_id')
        ->where('subjects.faculty_id', $faculty_id)->get();

        foreach ($faculty_teams as $team) {
            $team_first_year = $team->academic_year->first_year;
            $team_second_year = $team->academic_year->second_year;

            if($team_first_year == $group_first_year && $team_second_year == $group_second_year) {
                array_push($teams_group, $team);
            }
        }

        return count($teams_group);
    }

    public static function threeMostActiveTeamsInGroupOfFaculty($faculty_id, $group_first_year, $group_second_year)
    {
        $faculty_teams = Team::join('subjects', 'subjects.faculty_id', '=', 'teams.subject_id')
        ->where('subjects.faculty_id', $faculty_id)->get();

        foreach ($faculty_teams as $team) {
            $team_first_year = $team->academic_year->first_year;
            $team_second_year = $team->academic_year->second_year;

            if($team_first_year == $group_first_year && $team_second_year == $group_second_year) {
                Activity::where('team_id', $team->id); 
            }
        }
        // some code
    }

    // Chart
    public static function teamsTasksCountInGroupOfFaculty($faculty_id, $group_first_year, $group_second_year)
    {
        //
    }

    /******************************الكلية HR ******************************/
    public static function userCountInFaculty($faculty_id)
    {
        $faculty_users_count = User::where('faculty_id', $faculty_id)->get()->count();
        return $faculty_users_count;
    }

    // Chart
    public static function usersCountInLastTenYearsInFaculty($faculty_id)
    {
       //
    }

    /******************************المحافظة HR ******************************/
    public static function userCountInUniversity($university_id)
    {
        $university_users_count = User::join('faculties', 'users.faculty_id', '=', 'faculties.id')
        ->where('faculties.university_id', $university_id)->get()->count();

        return $university_users_count;
    }

    // Chart
    public static function usersInFacultiesCount($university_id)
    {
        $data = [];

        $data = DB::table('users')
       ->join('faculties', 'faculties.id', '=', 'users.faculty_id')
    //    ->where('faculties.university_id', $university_id)
       ->select('faculties.id', 'faculties.name', DB::raw('count(*) as volunteers_count'))
       ->groupBy('faculties.id', 'faculties.name')->get();

       return $data;
    }

    
     
    /******************************البورد******************************/








    // Call Statistics.
    public static function showDefault()
    {
        $data = [];

        $data['volunteers_count'] = Self::volunteersCount();
        $data['active_volunteers_count'] = Self::activeVolunteersCount();
        $data['faculties_count'] = Self::facultiesCount();
        $data['teams_count'] = Self::teamsCount();
        $data['users_last_ten_years'] = Self::usersLastTenYears();
        
        // $data['usersCountInGrourpOfFaculty'] = Self::usersCountInGrourpOfFaculty(1, "2022", "2023");
        return $data;
    }

    public static function adminStatistics()
    {
        $data = [];

        $data['accepted_certificates_count'] = Self::acceptedCertificatesCount();
        $data['regicted_certificates_count'] = Self::regictedCertificatesCount();
        $data['certificates_count_in_faculties'] = Self::certificatesCountInFaculties();
        
        return $data;
    }

    public static function universityStatistics($faculty_id)
    {
        $data = [];

        $faculty = Faculty::where('id', $faculty_id)->first();
        $university = Faculty::where('id', $faculty->university_id)->first();

        $data['user_count_in_university'] = Self::userCountInUniversity($university->id);
        $data['users_in_faculties_count'] = Self::usersInFacultiesCount($university->id);

        return $data;
    }

    public static function facultyStatistics()
    {
        $data = [];

        $data['user_count_in_faculty'] = Self::userCountInFaculty($faculty_id);
        $data['users_count_in_last_ten_years_in_faculty'] = Self::usersCountInLastTenYearsInFaculty($faculty_id);
        
        return $data;
    }

    public static function certificationStatistics()
    {
        $data = [];

        $data['accepted_certificates_count'] = Self::acceptedCertificatesCount();
        $data['regicted_certificates_count'] = Self::regictedCertificatesCount();
        $data['certificates_count_in_faculties'] = Self::certificatesCountInFaculties();

        return $data;
    }

    public static function groupBoardStatistics($faculty_id, $group_first_year, $group_second_year)
    {
        $data = [];

        $data['users_count_in_grourp_of_faculty'] = Self::usersCountInGrourpOfFaculty($faculty_id, $group_first_year, $group_second_year);
        // $data['teamsCountInGrourOfFaculty'] = Self::teamsCountInGrourOfFaculty($faculty_id, $group_first_year, $group_second_year);
        // $data['threeMostActiveTeamsInGroupOfFaculty'] = Self::threeMostActiveTeamsInGroupOfFaculty($faculty_id, $group_first_year, $group_second_year);
        // $data['teams_tasks_count_in_group_of_faculty'] = Self::teamsTasksCountInGroupOfFaculty($faculty_id, $group_first_year, $group_second_year);
        
        return $data;
    }
}
