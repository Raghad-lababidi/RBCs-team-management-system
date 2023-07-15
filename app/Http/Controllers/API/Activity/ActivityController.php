<?php

namespace App\Http\Controllers\API\Activity;

use App\Enums\ActivityStatusEnum;
use App\Http\Controllers\Controller;
use App\Http\Requests\Activity\GetActivityRequest;
use App\Http\Requests\Activity\GetAllActivitiesRequest;
use App\Http\Requests\Activity\StoreActivityRequest;
use App\Http\Requests\Activity\UpdateActivityStatusRequest;
use App\Http\Requests\Activity\CompleteActivityRequest;
use App\Services\ActivityService;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function create(StoreActivityRequest $request)
    {
        try {

            $leader = auth()->user()->id; 
            $success = ActivityService::create($request, $leader);

            if(!$success) {
                return $this->sendError('انت لست قائد فريق', 500);
            }

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function updateStatus(UpdateActivityStatusRequest $request)
    {
        try {
            $success = ActivityService::updateStatus($request->activity_id, $request->new_status);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

    public function all(GetAllActivitiesRequest $request)
    {
        try {

            $user_id = auth()->user()->id;

            $success = ActivityService::all($request, $user_id);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function delete(GetActivityRequest $request)
    {
        try {
            $success = ActivityService::delete($request->activity_id);

            return $this->sendResponse('تم الحذف بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في الحذف الرجاء المحاولة مجددا', 500);
        }
    }

    public function completeActivity(CompleteActivityRequest $request)
    {
        try {
            $success = ActivityService::completeActivity($request->activity_id);

            return $this->sendResponse('تم إتمام الوظيفة بنجاح', []);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ أثناء الإتمام، الرجاء المحاولة مجدداً', 500);
        }
    }
}
