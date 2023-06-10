<?php

namespace App\Http\Controllers\Dashboard\University;

use App\Http\Controllers\Controller;
use App\Http\Requests\Faculty\GetAllFacultiesRequest;
use App\Http\Requests\Faculty\StoreFacultyRequest;
use App\Http\Requests\Faculty\UpdateFacultyRequest;
use App\Services\FacultyService;
use Illuminate\Http\Request;

class FacultyController extends Controller
{
    public function all(GetAllFacultiesRequest $request)
    {
        try {
            $success = FacultyService::all($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function create(StoreFacultyRequest $request)
    {
        try {
            $success = FacultyService::create($request);

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function update(UpdateFacultyRequest $request)
    {
        try {
            $success = FacultyService::update($request);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

    public function getAllWithoutPaginate()
    {
        try {
            $success = FacultyService::getAllWithoutPaginate();

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
