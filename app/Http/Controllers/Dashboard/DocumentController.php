<?php

namespace App\Http\Controllers\Dashboard;

use App\Enums\DocumentTypeEnum;
use App\Enums\FilledFormStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\FilledForm;
use App\Models\User;
use Illuminate\Http\Request;
use App\Services\DocumentService;
use App\Services\Form\FilledFormService;
use App\Services\NotificationService;

class DocumentController extends Controller
{
    public function create(Request $request)
    {
        try {

            $filled_form = FilledForm::where('id', $request->filled_form_id)->first();

            if((int)$filled_form->status != (int)FilledFormStatusEnum::Waiting){
                return $this->sendError('تم اتخاذ إجراء من قبل لهذا الاستبيان', 500);
            }

            $status = FilledFormService::updateStatus($request);
            $success = DocumentService::create($request);

            /*--------------------------- Notification ---------------------------*/
            if($success) {
                $user = User::where('id', $request->user_id)->select('id', 'fcm_token')->get();

                $notification_title = "تم قبول طلبك.";

                if($request->type == DocumentTypeEnum::VOLUNTEER) {
                    $notification_body = "تم قبول طلبك ومنحك شهادة تطوع.";
                }else if($request->type == DocumentTypeEnum::EXPERIENCE) {
                    $notification_body = "تم قبول طلبك ومنحك شهادة خبرة.";
                }else if($request->type == DocumentTypeEnum::RECOMMENDATION) {
                    $notification_body = "تم قبول طلبك ومنحك رسالة توصية.";
                }else if($request->type == DocumentTypeEnum::TRAINING) {
                    $notification_body = "تم قبول طلبك ومنحك شهادة تدريب.";
                }
            
                $action = "certificate";
                $additional_data['action'] = $action; 
        
                // Send notification to team members
                NotificationService::sendToSomeUsers($user, $notification_title, $notification_body, $action, $additional_data);
           
            }
           
            return $this->sendResponse('تمت الإضافة بنجاح', $success);
        } catch (Exception $e) {
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

    public function all(Request $request)
    {
        try {
            $success = DocumentService::all($request);

            return $this->sendResponse('', $success);
        } catch (Exception $e) {
            return $this->sendError('هناك خطأ في جلب البيانات، الرجاء المحاولة مجدداً أو التواصل مع الإدارة', 500);
        }
    }
   
}
