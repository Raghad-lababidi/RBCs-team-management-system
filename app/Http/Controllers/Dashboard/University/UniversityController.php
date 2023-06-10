<?php

namespace App\Http\Controllers\Dashboard\University;

use App\Http\Controllers\Controller;
use App\Http\Requests\University\GetAllUniversitiesRequest;
use App\Http\Requests\University\StoreUniversityRequest;
use App\Http\Requests\University\UpdateUniversityRequest;
use App\Services\UniversityService;
use Illuminate\Http\Request;

class UniversityController extends Controller
{
    public function all(GetAllUniversitiesRequest $request)
    {
        try {
            $success = UniversityService::all($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function create(StoreUniversityRequest $request)
    {
        try {
            $success = UniversityService::create($request);

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function update(UpdateUniversityRequest $request)
    {
        try {
            $success = UniversityService::update($request);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

    public function getAllWithoutPaginate()
    {
        try {
            $success = UniversityService::getAllWithoutPaginate();

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
