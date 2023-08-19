<?php

namespace App\Http\Controllers\API\Activity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\CompleteTaskRequest;
use App\Http\Requests\Task\GetTaskRequest;
use App\Http\Requests\Task\StoreTaskRequest;
use App\Http\Requests\Task\UpdateTaskStatusRequest;
use App\Services\TaskService;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    public function create(StoreTaskRequest $request)
    {
        try {
            $success = TaskService::create($request);

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function updateStatus(UpdateTaskStatusRequest $request)
    {
        try {
            $success = TaskService::updateStatus($request->task_id, $request->new_status);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

    public function completeTask(CompleteTaskRequest $request)
    {
        try {
            $user_id = auth()->user()->id;

            $success = TaskService::completeTask($user_id, $request->task_id, $request->note);

            if(!$success) {
                return $this->sendError('ليس لديك الصلاحية لإتمام هذه المهمة', 401);
            }

            return $this->sendResponse('تم إتمام المهمة بنجاح', []);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ أثناء الإتمام، الرجاء المحاولة مجدداً', 500);
        }
    }

    public function delete(GetTaskRequest $request)
    {
        try {
            $user = auth()->user();
            $success = TaskService::delete($request->task_id, $user->id);

            return $this->sendResponse('تم الحذف بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في الحذف الرجاء المحاولة مجددا', 500);
        }
    }
}
