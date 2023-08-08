<?php

namespace App\Services;

use App\Models\Team;
use App\Models\User;
use App\Models\UserTeam;

/**
 * Class TeamService
 * @package App\Services
 */
class TeamService
{
    public static function create($request)
    {
        $years = [];

        $years = [
            'first_year' => $request->academic_year[0],
            'second_year' => $request->academic_year[1],
        ];

        $academic_year = json_encode($years);
        
        $team = Team::create([
            'name' => $request->name,
            'members_count' => count($request->member_ids),
            'academic_year' => $academic_year,
            'subject_id' => $request->subject_id,
        ]);

        $team->users()->syncWithoutDetaching($request->member_ids);

        /*--------------------------- Notification ---------------------------*/
        $users = User::whereIn('id', $request->member_ids)->select('id', 'fcm_token')->get();

        $notification_title = "انضمام لفريق جديد";
        $notification_body = "أصبحت الآن عضو من أعضاء فريق ".$team->name.".";

        $action = "team";
        $additional_data['action'] = $action;
        
        // Send notification to team members
        NotificationService::sendToSomeUsers($users, $notification_title, $notification_body, $action, $additional_data);

        return [];
    }

    public static function update($request)
    {
        $team = Team::where('id', $request->team_id)->first();

        if(isset($request->academic_year[0])) {
            $years['first_year'] = $request->academic_year[0];
        } else {
            $years['first_year'] = $team->academic_year->first_year;
        }

        if(isset($request->academic_year[1])) {
            $years['second_year'] = $request->academic_year[1];
        } else {
            $years['first_year'] =  $team->academic_year->second_year;
        }

        $academic_year = json_encode($years);

        $team->name = isset($request->name)?$request->name : $team->name;
        $team->academic_year = $academic_year;
        $team->subject_id = isset($request->subject_id) ? $request->subject_id : $team->subject_id;

        if(isset($request->member_ids)) {
            $team->users()->syncWithoutDetaching($request->member_ids);
        }

            $team->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $teams = Team::with('subject', 'users');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $teams->where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $teams = $teams->paginate($per_page);

        $data = $teams;

        return $data;
    }

    public static function details($team_id)
    {
        $data = [];
        $team = Team::where('id', $team_id)->with('subject', 'users')->first();
        $data = $team;
        return $data;
    }

    public static function getMembers($team_id)
    {
        $data = [];
        $teamMembers = UserTeam::where('team_id', $team_id)->join('users', 'users_teams.user_id', '=', 'users.id')
        ->select('users.id as user_id', 'users.ar_full_name as user_name')->get();
        $data = $teamMembers;
        return $data;
    }

    public static function getMyTeams($user_id)
    {
        $data = [];

        $myTeams = UserTeam::where('user_id', $user_id)
        ->leftjoin('teams', 'users_teams.team_id', '=', 'teams.id')
        ->leftjoin('subjects', 'teams.subject_id', '=', 'subjects.id')
        ->select('teams.id', 'teams.name', 'teams.members_count', 'teams.academic_year', 'teams.status as team_status', 'users_teams.job_title', 'users_teams.status as user_status', 'users_teams.points_count', 'subjects.name as subject_name', 'users_teams.is_leader')
        ->get();

        foreach($myTeams as $myTeam) {
            $myTeam->academic_year = json_decode($myTeam->academic_year);
        }

        $data = $myTeams;
        return $data;
    }
}
