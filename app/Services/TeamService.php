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

        return [];
    }

    public static function update($request)
    {
        $team = Team::where('id', $request->team_id)->first();

        $team->academic_year = json_decode($team->academic_year);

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
