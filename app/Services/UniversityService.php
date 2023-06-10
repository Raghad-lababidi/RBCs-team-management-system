<?php

namespace App\Services;

use App\Models\University;

/**
 * Class UniversityService
 * @package App\Services
 */
class UniversityService
{
    public static function create($request)
    {
        University::create([
            'name' => $request->name,
            'city' => $request->city,
            'join_date' => $request->join_date,
        ]);

        return [];
    }

    public static function update($request)
    {
        $university = University::where('id', $request->university_id)->first();

        $university->name = isset($request->name)? $request->name : $university->name;
        $university->city = isset($request->city)?$request->city : $university->city;
        $university->join_date = isset($request->join_date)?$request->join_date : $university->join_date;
        
        $university->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $universities = University::with('faculties');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $universities->where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $universities = $universities->paginate($per_page);

        $data = $universities;

        return $data;
    }

    public static function getAllWithoutPaginate()
    {
        $data = [];

        $universities = University::select('id', 'name')->get();

        $data = $universities;

        return $data;
    }
}
