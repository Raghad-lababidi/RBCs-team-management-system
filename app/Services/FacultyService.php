<?php

namespace App\Services;

use App\Models\Faculty;
use Illuminate\Support\Facades\DB;

/**
 * Class FacultyService
 * @package App\Services
 */
class FacultyService
{
    public static function create($request)
    {
        $last_id = DB::table('faculties')->orderBy('id', 'DESC')->first()->id;

        Faculty::create([
            'id' => $last_id + 1,
            'name' => $request->name,
            'join_date' => $request->join_date,
            'university_id' => $request->university_id,
        ]);

        return [];
    }

    public static function update($request)
    {
        $faculty = Faculty::where('id', $request->faculty_id)->first();

        $faculty->name = isset($request->name)?$request->name : $faculty->name;
        $faculty->join_date = isset($request->join_date)?$request->join_date : $faculty->join_date;
        $faculty->university_id = isset($request->university_id)?$request->university_id : $faculty->university_id;

        $faculty->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $faculties = Faculty::with('university', 'subjects');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $faculties->where('name', 'LIKE', '%' . $search_keyword . '%');
        }

        $faculties = $faculties->paginate($per_page);

        $data = $faculties;

        return $data;
    }

    public static function getAllWithoutPaginate()
    {
        $data = [];

        $faculties = Faculty::select('id', 'name')->get();

        $data = $faculties;

        return $data;
    }

}
