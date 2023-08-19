<?php

namespace App\Services;

use App\Models\Subject;

/**
 * Class SubjectService
 * @package App\Services
 */
class SubjectService
{
    public static function create($request)
    {
        Subject::create([
            'name' => $request->name,
            'en_name' => $request->en_name,
            'year' => $request->year,
            'semester' => $request->semester,
            'faculty_id' => $request->faculty_id,
        ]);

        return [];
    }

    public static function update($request)
    {
        $subject = Subject::where('id', $request->subject_id)->first();

        $subject->name = isset($request->name)?$request->name : $subject->name;
        $subject->en_name = isset($request->en_name)?$request->en_name : $subject->en_name;
        $subject->year = isset($request->year)?$request->year : $subject->year;
        $subject->semester = isset($request->semester)?$request->semester : $subject->semester;
        $subject->faculty_id = isset($request->faculty_id)?$request->faculty_id : $subject->faculty_id;

        $subject->save();

        return [];
    }

    public static function all($request)
    {
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $subjects = Subject::with('faculty');

        if (isset($request->search)) {
            $search_keyword = $request->search;
            $subjects->where('name', 'LIKE', '%' . $search_keyword . '%');
        } 
        
        $subjects = $subjects->paginate($per_page);

        $data = $subjects;

        return $data;
    }

}
