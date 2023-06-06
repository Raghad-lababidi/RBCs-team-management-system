<?php

namespace App\Http\Controllers\API\Activity;

use App\Http\Controllers\Controller;
use App\Http\Requests\Task\CompleteTaskRequest;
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
            $success = TaskService::updateStatus($request);

            return $this->sendResponse('تم التعديل بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في التعديل، الرجاء المحاولة مجددا', 500);
        }
    }

    public function completeTask(CompleteTaskRequest $request)
    {
        try {
            $success = TaskService::completeTask($request->task_id, $request->note);

            return $this->sendResponse('تم إتمام المهمة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ أثناء الإتمام، الرجاء المحاولة مجدداً', 500);
        }
    }
}
