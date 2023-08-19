<?php

namespace App\Http\Controllers\API\Form;

use App\Enums\UserVolunteerStatusEnum;
use App\Http\Controllers\Controller;
use App\Models\Form;
use App\Models\User;
use App\Models\UserVolunteerYear;
use Illuminate\Http\Request;
use App\Services\Form\FilledFormService;
use App\Services\Form\FilledFormFieldService;
use Illuminate\Support\Facades\DB;

class FilledFormController extends Controller
{
    public function create(Request $request)
    {
        try {
            $user = auth()->user();

            DB::beginTransaction();

           return $form = Form::join('form_types', 'form_types.id', '=', 'forms.form_type_id')
            ->where('forms.id', $request->form_id)
            ->select('form_types.name as form_type')->first();
            
            if($form->form_type == "طلب تجميد") {

                $user_unactive = UserVolunteerYear::where('user_id', $user->id)->where('status', UserVolunteerStatusEnum::UnActive)->get()->count();
                if($user_unactive == 2) {
                    return $this->sendError('لا يمكنك التقدم بطلب تجميد، لقد تجاوزت الحد وقمت بالتجميد مرتين من قبل.', 500);
                }
            } else if($form->form_type == "طلب مغادرة") {
                $user = User::where('id', $user->id)->first();
                if($user->status == UserVolunteerStatusEnum::Leaved){
                    return $this->sendError('لا يمكنك التقدم بطلب مغادرة انت مغادر بالفعل.', 500);

                }
            }

            $filled_form = FilledFormService::create($request);
            if(isset($request->fields)){
            $fields = json_decode($request->fields);
            
            foreach ($fields as $field) {
                $filled_field = FilledFormFieldService::create($field, $filled_form->id);
            }
            }
            DB::commit();
            return $this->sendResponse('تمت الإضافة بنجاح');
        } catch (Exception $e) {
            DB::rollBack();
            return $this->sendError('حدث خطأ ما أثناء الإضافة، الرجاء تحديث الصفحة والمحاولة مجدداً أو تواصل مع الإدارة', 500);
        }
    }

}
