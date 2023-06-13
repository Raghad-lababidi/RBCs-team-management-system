<?php

namespace App\Services;

use App\Enums\FilledFormStatusEnum;
use App\Enums\UserVolunteerStatusEnum;
use App\Models\Activity;
use App\Models\Faculty;
use App\Models\FilledForm;
use App\Models\Task;
use App\Models\Team;
use App\Models\User;
use App\Models\UserVolunteerYear;
use Illuminate\Support\Facades\DB;

/**
 * Class StatisticsService
 * @package App\Services
 */
class StatisticsService
{
    /******************************عام******************************/
    public static function usersCount()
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

    /******************************مجلس دفعة******************************/
    public static function usersCountInGrourpOfFaculty($faculty_id, $group_first_year, $group_second_year)
    {
        $users_group['users_group'] = [];

        $faculty_users = User::where('faculty_id', $faculty_id)->get();

        foreach ($faculty_users as $user) {
            $user_first_year = $user->university_statrt_date->first_year;
            $user_second_year = $user->university_statrt_date->second_year;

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
        $rejected_certificates_count = FilledForm::where('status', FilledFormStatusEnum::Unacceptable)
        ->join('forms', 'forms', '=', 'filled_forms.form_id')
        ->join('form_types', 'form_types.id', '=', 'forms.form_type_id')
        ->where('form_types.name', 'طلب شهادة تطوع')->select('filled_forms.id')
        ->get()->count();

        return $rejected_certificates_count;
    }
     
    /******************************الكلية HR ******************************/
    public static function userCountInFaculty($faculty_id)
    {
        $faculty_users_count = User::where('faculty_id', $faculty_id)->get()->count();
        return $faculty_users_count;
    }

    /******************************المحافظة HR ******************************/
    public static function userCountInUniversity($university_id)
    {
        $university_users_count = User::join('faculties', 'user.faculty_id', '=', 'faculties.id')
        ->where('faculties.university_id', $university_id)->get()->count();

        return $university_users_count;
    }

    // Charts
    public static function volunteersDuringYear()
    {
        $volunteers_during_year = DB::table('users') ->select([DB::raw('count(id) as users_count'),  
        DB::raw('volunteer_date')],)
        ->groupBy(DB::raw('volunteer_date'))
        ->get();
        
        foreach ($volunteers_during_year as $item) {
            $item->volunteer_date = json_decode($item->volunteer_date);
        }
        return $volunteers_during_year ; 
    }

    public static function tasksFacultyTeams()
    {
        //
    }

    public static function universityCertificate()
    {
        //
    }

    public static function userCountInFacultiesOfUniversity()
    {
        //
    }

    public static function show()
    {
        $data = [];

        $data['accepted_certificates_count'] = Self::acceptedCertificatesCount();
        $data['users_count'] = Self::usersCount();
        $data['faculties_count'] = Self::facultiesCount();
        $data['teams_count'] = Self::teamsCount();

        $data['volunteers_during_year'] = Self::volunteersDuringYear();
        
        return $data;
    }
    
}
