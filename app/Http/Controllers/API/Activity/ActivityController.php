<?php

namespace App\Http\Controllers\API\Activity;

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

            if($success == "unactive") {
                return $this->sendError('لا يمكنك الإضافة، فعالية الفريق انتهت', 401);
            }

            if(!$success) {
                return $this->sendError('انت لست قائد فريق', 401);
            }
            
            return $this->sendResponse('تمت الإضافة بنجاح', []);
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

            $success = ActivityService::all($request, $request->team_id);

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

            if(!$success) {
                return $this->sendError('لا يمكنك إتمام الوظيفة، هناك مهام بحالة انتظار أو مهام جارية يجب انهائها', 500);
            }
            return $this->sendResponse('تم إتمام الوظيفة بنجاح', []);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ أثناء الإتمام، الرجاء المحاولة مجدداً', 500);
        }
    }
}
