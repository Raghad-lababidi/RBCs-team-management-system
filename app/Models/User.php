<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\SemesterEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $guard_name = 'sanctum';

    protected $fillable = [
        'uuid',
        'ar_full_name',
        'en_full_name',
        'user_name',
        'gender',
        'personal_image',
        'alternate_personal_image',
        'university_statrt_date',
        'graduation_date',
        'volunteer_date',
        'volunteer_semester',
        'email',
        'mobile_phone',
        'facebook_account',
        'is_hold_volunteer_certificate',
        'skills_and_talents',
        'experiences',
        'password',
        'faculty_id',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'volunteer_semester' => SemesterEnum::class,
        'email_verified_at' => 'datetime',
        'gender' => 'boolean',
    ];

    public function getVolunteerDateAttribute($value)
    {
        return json_decode($value);
    }

    public function getUniversityStartDateAttribute($value)
    {
        return json_decode($value);
    }

    public function getGraduationDateAttribute($value)
    {
        return json_decode($value);
    }

    // Relations
    public function teams()
    {
        return $this->belongstoMany(Team::class,'users_teams');
    }

    public function filledForms() {
        return $this->hasMany('App\Models\FilledForm', 'user_id');
    }

    public function warnings() {
        return $this->hasMany('App\Models\Warning', 'user_id');
    }

    public function honorings() {
        return $this->hasMany('App\Models\Honoring', 'user_id');
    }

    public function documents() {
        return $this->hasMany('App\Models\Document', 'user_id');
    }

    public function faculty() {
        return $this->belongsto('App\Models\Faculty', 'faculty_id');
    }
}
