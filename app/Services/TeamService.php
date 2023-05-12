<?php

namespace App\Services;

use App\Models\Team;

/**
 * Class TeamService
 * @package App\Services
 */
class TeamService
{
    public static function create($request)
    {
        $team = Team::create([
            'name' => $request->name,
            'members_count' => count($request->member_ids),
            'academic_year' => $request->academic_year,
            'subject_id' => $request->subject_id,
        ]);

        $team->users()->syncWithoutDetaching($request->member_ids);

        return [];
    }

    public static function update($request)
    {
        $team = Team::where('id', $request->team_id)->first();

        $team->name = isset($request->name)?$request->name : $team->name;
        $team->academic_year = isset($request->year)?$request->year : $team->academic_year;
        $team->subject_id = isset($request->subject_id)?$request->subject_id : $team->subject_id;

        if(isset($request->member_ids))
            $team->users()->syncWithoutDetaching($request->member_ids);

        $team->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $teams = Team::with('users');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $teams = Team::where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $teams = $teams->paginate($per_page);

        $data = $teams;

        return $data;
    }

    public static function details($request)
    {
        $data = [];

        $team = Team::where('id', $request->team_id)->with('subject', 'users')->first();

        $data = $team;

        return $data;
    }
}
