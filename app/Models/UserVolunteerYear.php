<?php

namespace App\Models;

use App\Enums\UserVolunteerStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserVolunteerYear extends Model
{
    use HasFactory;

    protected $table = 'users_volunteer_years';

    protected $fillable = [
        'user_id',
        'volunteer_year_id',
        'status',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => UserVolunteerStatusEnum::class,
    ];

    // Relations
}
