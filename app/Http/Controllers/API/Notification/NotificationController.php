<?php

namespace App\Http\Controllers\API\Notification;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\ShowNotificationsRequest;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function show(ShowNotificationsRequest $request) 
    {
        try{
            $user = auth()->user();
            $success = NotificationService::show($user, $request->per_page);
            return $this->sendResponse('', $success);
        }catch(Exception $e){
            return $this->sendError(__('messages.get_data_error'), 500);
        }
    }
}
