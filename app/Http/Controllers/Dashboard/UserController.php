<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Services\UserService;
use App\Notifications\AddUserNotification;

use App\Http\Requests\Warning\GiveWarningRequest;
use App\Http\Requests\Honoring\GiveHonoringRequest;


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

    public function allUniversity(Request $request)
    {
        try {
            $success = UserService::allUniversity($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }

    public function allFaculty(Request $request)
    {
        try {
            $success = UserService::allFaculty($request);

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

    public function giveWarning(GiveWarningRequest $request)
    {
        try {
            $success = UserService::giveWarning($request);

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function giveHonoring(GiveHonoringRequest $request)
    {
        try {
            $success = UserService::giveHonoring($request);

            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }
}
