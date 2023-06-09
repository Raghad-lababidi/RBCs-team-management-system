<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\Notification\SendNotificationRequest;
use App\Services\NotificationService;

class NotificationController extends Controller
{
    public function send_notification(SendNotificationRequest $request)
    {
        try {
            
            $success = NotificationService::send($request);

            return $this->sendResponse(__('notifications.send_notification_successfully'), $success);
        } catch (Exception $e) {
            return $this->sendError(__('notifications.send_notification_error'), 500);
        }
    }

    public function all() 
    {
        try{
            $success = NotificationService::all();
            return $this->sendResponse('', $success);
        }catch(Exception $e){
            return $this->sendError(__('messages.get_data_error'), 500);
        }
    }
}
