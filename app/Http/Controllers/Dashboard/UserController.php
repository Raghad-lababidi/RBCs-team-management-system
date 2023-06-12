<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Notifications\AddUserNotification;

class UserController extends Controller
{

    public function create(Request $request)
    {
        try {

            $data = UserService::create($request);
            $data['user']->notify(new AddUserNotification($data['password']));

            return $this->sendResponse(' تمت الإضافة بنجاح و إرسال الرد إلى البريد الإلكتروني للمتطوع');
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function giveRole(Request $request)
    {
        try {
            $success = UserService::giveRole($request);

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function removeRole(Request $request)
    {
        try {
            $success = UserService::removeRole($request);

            return $this->sendResponse('تمت الإزالة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإزالة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function getRoles(Request $request)
    {
        try {
            $success = UserService::getRoles($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function all(Request $request)
    {
        try {
            $success = UserService::all($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function getAccount(Request $request)
    {
        try {
            $success = UserService::getAccount($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
}
