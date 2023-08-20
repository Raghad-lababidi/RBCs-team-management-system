<?php

namespace App\Services\Form;

use App\Enums\FilledFormStatusEnum;
use App\Models\Form;
use App\Enums\FormStatusEnum;
use App\Enums\UserVolunteerStatusEnum;
use App\Models\FilledForm;
use App\Models\User;
use App\Models\UserVolunteerYear;
use Carbon\Carbon;
use App\Services\FileService;
use App\Services\NotificationService;
use Illuminate\Support\Facades\Auth;
/**
 * Class FormService
 * @package App\Services
 */
class FormService
{
    public static function create($request)
    {
        $user = Auth::user();

        if(isset($request->image)){
            $new_form_image = FileService::upload_file($request->file('image'), 'Form_images');
        }
        
        $form=Form::create([
            'name' => $request->name,
            'description' => isset($request->description)? $request->description : null,
            'image' => isset($new_form_image )? $new_form_image: null,
            'status' => FormStatusEnum::Active(),
            'is_template' => isset($request->is_template)?$request->is_template: 0,
            'expired_date' => isset($request->expired_date)? $request->expired_date : null,
            'form_type_id' => $request->form_type_id,
            'user_id' => $user->id,
        ]);

        $user = User::where('faculty_id', $user->faculty_id)->where('id', '!=', $user->id)->select('id', 'fcm_token')->get();

        $notification_title = "استبيان جديد! ";
        $notification_body = "هناك استبيان جديد يمكنك المشاركة به";

        $action = "form";
        $additional_data['action'] = $action;

        // Send notification to users in same unite
        NotificationService::sendToSomeUsers($user, $notification_title, $action, $notification_body);

        return $form;
    } 
    
    public static function all($request)
    { 
        $data = [];

        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;

        $forms =Form::with('formType')->latest();
        
        if(isset($request->search)){
        $search_keyword = $request->search;
        $forms->where('name', 'LIKE', '%' . $search_keyword . '%');  
        } 

        if(isset($request->status)){  
            $forms->where('status',$request->status);
        }
        if(isset($request->type)){  
            $forms->where('form_type_id',$request->type);
        }
        $forms = $forms->paginate($per_page);
        $data = $forms;

        return $data;

    }

    public static function getForm($id)
    { 
        $form=Form::with('groups.fields.type')
            ->with('groups.fields.options')
            ->find($id);

        return $form;
    } 

    public static function delete($id)
    { 
        $form=Form::where('id',$id)->delete();

        return [];
    } 

    public static function getFormByType($type_id)
    { 
        $form = Form::where('form_type_id',$type_id)->latest()->first();

        if(isset($form)) {
            return $form;
        }
        
        return [];
    } 

    public static function formExpired($form)
    {
        if (( $form->expired_date!=null && Carbon::parse($form->expired_date) < Carbon::now() ) || $form->status == '2') {
            return true;
        }
        return false;
    }

    public static function updateStatus($request)
    {
        $task = Form::where('id', $request->form_id)->first();

        $task->status = FormStatusEnum::getStatus($request->new_status);
        
        $task->save();

        return [];
    }

    public static function getTemplateForms()
    { 
        $forms=Form::with('formType')->select('id','name','form_type_id')->where('is_template',1)->get()->groupBy('form_type_id');

        return $forms;
    }

    public static function updateTemplate($request)
    {
        $form = Form::where('id', $request->form_id)->first();

        $form->is_template = $request->new_status;
        
        $form->save();

        return [];
    }

    public static function getForms($request)
    { 
        $data=[];
        $user=Auth::user();
        $data['faculty_forms']=Form::with('formType')->whereHas('user', function ($query)use($user){
            $query->where('faculty_id', $user->faculty_id);
        })->where('status', 0)->latest()->get();

        $data['university_forms']=Form::with('formType')->whereHas('user', function ($query)use($user){
            $query->whereHas('faculty', function ($query)use($user){
                $query->where('university_id', $user->faculty->university_id);
            });
        })->where('status', 0)->latest()->get();

        return $data;
    } 

    public static function replyUnactive($filled_form_id, $is_accept)
    { 
        $filled_form = FilledForm::where('id', $filled_form_id)->first();

        if($filled_form->status != "2") {
            return false;
        }

        if($is_accept == 1) {
            $user = User::where('id', $filled_form->user_id)->first();
            $user->status = UserVolunteerStatusEnum::UnActive;

            $filled_form->status = FilledFormStatusEnum::Acceptable;

            $user_volunteer_year = UserVolunteerYear::where('user_id', $filled_form->user_id)->orderBy('created_at', 'DESC')->first();
            $user_volunteer_year->status = UserVolunteerStatusEnum::UnActive;

            $user_volunteer_year->save();
            $user->save();

        } else if($is_accept == 0) {
                $filled_form->status = FilledFormStatusEnum::Unacceptable;
        }

        $filled_form->save();

        return true;
    } 

    public static function replyLeave($filled_form_id, $is_accept)
    { 
        $filled_form = FilledForm::where('id', $filled_form_id)->first();

        if($filled_form->status != "2") {
            return false;
        }

        if($is_accept == 1) {
            $user = User::where('id', $filled_form->user_id)->first();
            $user->status = UserVolunteerStatusEnum::Leaved;

            $filled_form->status = FilledFormStatusEnum::Acceptable;

            $user_volunteer_year = UserVolunteerYear::where('user_id', $filled_form->user_id)->orderBy('created_at', 'DESC')->first();
            $user_volunteer_year->status = UserVolunteerStatusEnum::Leaved;

            $user_volunteer_year->save();
            $user->save();

        } else if($is_accept == 0) {
                $filled_form->status = FilledFormStatusEnum::Unacceptable;
        }

        $filled_form->save();

        return true;
    } 
}
