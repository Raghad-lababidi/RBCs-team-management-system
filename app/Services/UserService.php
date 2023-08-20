<?php

namespace App\Services;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use App\Services\FileService;
use Carbon\Carbon;
use App\Enums\SemesterEnum;
use Illuminate\Support\Str;
use Hash;
use Illuminate\Support\Facades\Crypt;

use App\Models\User;
use App\Models\UserTeam;
use App\Models\FilledForm;
use App\Models\Warning;
use App\Models\Honoring;
use App\Models\Faculty;

/**
 * Class UserService
 * @package App\Services
 */
class UserService
{
    
    public static function create($request)
    {
        $university_id= Faculty::where('id',$request->faculty_id)->pluck('university_id');
        if($request->volunteer_semester='first'){
            $month='09';
        }
        else{
            $month='02';
        }

        $count=User::where('faculty_id',$request->faculty_id)->where('university_start_date->first_year',$request->university_start_date[0])->count();
        $uuid = $university_id[0].$request->faculty_id.$request->volunteer_date[0].$month.$request->university_start_date[0].dechex($count+1);
        $password = Str::random(8);
        $university = [
            'first_year' => $request->university_start_date[0],
            'second_year' => $request->university_start_date[1],
        ];
        $graduation = [
            'first_year' => $request->graduation_date[0],
            'second_year' => $request->graduation_date[1],
        ];
        $volunteer = [
            'first_year' => $request->volunteer_date[0],
            'second_year' => $request->volunteer_date[1],
        ];

        $university_start_date = json_encode($university);

        $graduation_date = json_encode($graduation);

        $volunteer_date = json_encode($volunteer);

        $user=User::create([
            'uuid' => $uuid,
            'ar_full_name' => $request->ar_full_name,
            'en_full_name' => $request->en_full_name,
            'gender' => $request->gender,
            'university_statrt_date' => $university_start_date,
            'graduation_date' => $graduation_date,      
            'volunteer_date' => $volunteer_date,  
            'volunteer_semester' => SemesterEnum::getStatus($request->volunteer_semester),
            'skills_and_talents' => isset($request->skills_and_talents)? $request->skills_and_talents :null, 
            'experiences' => isset($request->experiences)? $request->experiences :null, 
            'user_name' => $request->user_name, 
            'mobile_phone' => $request->mobile_phone, 
            'facebook_account' => isset($request->facebook_account)? $request->facebook_account :null,
            'email' => $request->email,
            'password' => Hash::make($password),
            'is_hold_volunteer_certificate' => 0,
            'faculty_id' => $request->faculty_id,
             
        ]);
        $data['user']=$user;
        $data['password']=$password;
        return $data;
    }

    public static function all($request)
    {
        $data=[];
        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;
        $users = User::with(['faculty.university' =>function($query){
            $query->select('id','name','city');
        }])->with(['faculty' =>function($query){
            $query->select('id','name','university_id');
        }])->select('id', 'ar_full_name','uuid','volunteer_date','faculty_id');
          
        if(isset($request->search)){
            $search_keyword = $request->search;
            $users->where('ar_full_name', 'LIKE', '%' . $search_keyword . '%');
        } 
    
        if(isset($request->faculty)){  
            $users->where('faculty_id',$request->faculty);
        }
        if(isset($request->university)){  
            $university_id = $request->university;
            $users->whereHas('faculty.university', function ($query)use($university_id){
                $query->where('id', $university_id);
            });
        }
        if(isset($request->sort_order)){
            $users->orderBY('volunteer_date',$request->sort_order);
        }

        $users = $users->paginate($per_page);
        $data = $users;
        
        return $data;
    }

    public static function allUniversity($request)
    {
        $data=[];
        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;
        $users = User::with(['faculty.university' =>function($query){
            $query->select('id','name','city')->where('id', Auth::user()->faculty->university_id);
        }])->with(['faculty' =>function($query){
            $query->select('id','name','university_id');
        }])->select('id', 'ar_full_name','uuid','volunteer_date','faculty_id');
          
        if(isset($request->search)){
            $search_keyword = $request->search;
            $users->where('ar_full_name', 'LIKE', '%' . $search_keyword . '%');
        } 
    
        if(isset($request->faculty)){  
            $users->where('faculty_id',$request->faculty);
        }
       
        if(isset($request->sort_order)){
            $users->orderBY('volunteer_date',$request->sort_order);
        }

        $users = $users->paginate($per_page);
        $data = $users;
        
        return $data;
    }

    public static function allFaculty($request)
    {
        $data=[];
        isset($request->per_page)? $per_page = $request->per_page: $per_page = 8;
        $users = User::with(['faculty.university' =>function($query){
            $query->select('id','name','city');
        }])->with(['faculty' =>function($query){
            $query->select('id','name','university_id')->where('id', Auth::user()->faculty->id);
        }])->select('id', 'ar_full_name','uuid','volunteer_date','faculty_id');
          
        if(isset($request->search)){
            $search_keyword = $request->search;
            $users->where('ar_full_name', 'LIKE', '%' . $search_keyword . '%');
        } 
       
        if(isset($request->sort_order)){
            $users->orderBY('volunteer_date',$request->sort_order);
        }

        $users = $users->paginate($per_page);
        $data = $users;
        
        return $data;
    }
  
    public static function getAccount($request)
    {
        $data=[];
        $user = User::with(['faculty.university' =>function($query){
            $query->select('id','name','city');
        }])
        ->with(['faculty' =>function($query){
            $query->select('id','name','university_id');
        }])
        ->where('id', $request->user_id)
        ->with('warnings','honorings','documents','teams.subject')->withCount(['documents' =>function($query){
            $query->where('type', 1);
        }])->first();
       $data = $user;
   
        return $data;
    }

    public static function updatePhoto($request)
    {
        $data=[];
        $user =Auth::user();

        if (isset($request->image)) {
            $old_profile_image = $user->personal_image;
            if ($user->personal_image!= null) {
                $new_profile_image = FileService::update_file($request->file('image'), $old_profile_image, 'profile_images');
                $user->personal_image = $new_profile_image;
            } else {
                $new_profile_image = FileService::upload_file($request->file('image'), 'profile_images');
                $user->personal_image = $new_profile_image;
            }
        }
        $user->save();
        $data['new_image']=$user->personal_image;
        return $data;
    }

    public static function getInfo()
    {
        $data=[];
        $user=Auth::user();
        $data['user'] = User::select('id','ar_full_name','en_full_name','personal_image','volunteer_semester','user_name','mobile_phone','facebook_account','email')
        ->where('id', $user->id)
        ->withCount('warnings','documents')->first();
        $data['position'] = UserTeam::select('is_leader')->where('user_id', $user->id)->latest()->first();
        $data['role'] = $user->getRoleNames();
    

        return $data;
    }

    public static function getWarnings()
    {
        $warnings =Auth::user()->warnings;

        return $warnings;
    }

   public static function getHonorings()
    {
        $honorings =Auth::user()->honorings;

        return $honorings;
    }

    public static function getDocuments()
    {
        $documents =Auth::user()->documents;

        return $documents;
    }
    public static function getBouns()
    {
        $bonus=0;
        $user_id =Auth::user()->id;
        $user_teams = UserTeam::where('user_id', $user_id)->get();
        foreach( $user_teams as $team){
          $bonus += $team->points_count;
        }

        return $bonus;
    }

    public static function giveRole($request)
    {
        $user = User::where('id',$request->user_id)->first();
        $user->assignRole($request->role_name);
        $user->save();

        /*--------------------------- Notification ---------------------------*/
        $notification_title = "دور جديد!";
        $notification_body = " تم منحك صلاحيات جديدة ك ".$request->role_name.".";

        $user = User::where('id',$request->user_id)->get();
        
        $action = "profile";
        $additional_data['action'] = $action;

        // Send notification to specific user
        NotificationService::sendToSomeUsers($user, $notification_title, $notification_body, $action, $additional_data);

        return [];
    }

    public static function removeRole($request)
    {
        $user = User::where('id',$request->user_id)->first();
        $user->removeRole($request->role_name);
        $user->save();
        
        return [];
    }

    public static function getRoles($request)
    {
        $data=[];
        $user = User::where('id',$request->user_id)->first();
        $data['roles'] = $user->getRoleNames();
        
        return $data;
    }

    public static function getFilledForm()
    {
        $user = Auth::user();
        $filled_forms = FilledForm::with('form')->where('user_id',$user->id)->orderBy('created_at', 'DESC')->get();

        return $filled_forms;
    }

    public static function giveWarning($request)
    {
        Warning::create([
            'reason' => $request->reason,
            'description' => $request->description,
            'date' => $request->date,
            'type' => $request->type,
            'user_id' => $request->user_id,
        ]);

        /*--------------------------- Notification ---------------------------*/
        $notification_title = "إنذار لك!";
        $notification_body = "تم توجيه إنذار جديد بحقك. ";

        $user = User::where('id', $request->user_id)->get();
        
        $action = "warning";
        $additional_data['action'] = $action;

        // Send notification to specific user
        NotificationService::sendToSomeUsers($user, $notification_title, $notification_body, $action, $additional_data);

        return [];
    }

    public static function giveHonoring($request)
    {
        Honoring::create([
            'reason' => $request->reason,
            'description' => $request->description,
            'date' => $request->date,
            'user_id' => $request->user_id,
        ]);

        /*--------------------------- Notification ---------------------------*/
        $notification_title = "تكريم لك!";
        $notification_body = "تم منحك تكريم جديد.";

        $user = User::where('id', $request->user_id)->get();
        
        $action = "honoring";
        $additional_data['action'] = $action;

        // Send notification to specific user
        NotificationService::sendToSomeUsers($user, $notification_title, $notification_body, $action, $additional_data);

        return [];
    }

    public static function getProfile($user_id)
    {
        $user = User::where('id', $user_id)->first();
        return $user;
    }
}
