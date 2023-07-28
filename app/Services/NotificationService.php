<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use App\Models\UserNotification;

/**
 * Class Notification
 * @package App\Services
 */
class NotificationService
{
    public static function send($request)
    {
        $users = User::select('id','fcm_token')->whereNotNull('fcm_token')->get();
        Notification::create([
            'title' => $request->title,
            'body' => $request->body,
            'is_public' => true,
            // 'action' => $action,
         ]);

       return  FirebaseService::sendNotification($users, $request->title, $request->body);
    }

    public static function sendToSomeUsers($users, $title, $body, $action = null, $data = [])
    {
        $notifications = Notification::create([
            'title' => $title,
            'body' => $body,
            'is_public' => false,
            'action' => $action,
         ]);
       
        $notifications->users()->syncWithoutDetaching($users->pluck('id'));

       return  FirebaseService::sendNotification($users, $title, $body, $data);
    }

    public static function show($user, $per_page = 8)
    {
        $notifications = Notification::where('is_public', 1)
        ->select('id', 'title', 'body', 'created_at', 'notifications.action');

        $user_notifications = UserNotification::where('user_notifications.user_id', $user->id)
        ->join('notifications', 'user_notifications.notification_id', '=', 'notifications.id')
        ->select('notifications.id', 'notifications.title', 'notifications.body', 'notifications.created_at', 'notifications.action');

        $notifications->union($user_notifications);

       return $notifications->orderBy('created_at', 'desc')->paginate($per_page);
    }

}
