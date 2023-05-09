<?php

namespace App\Models;

use App\Enums\UserUnitStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserUnit extends Model
{
    use HasFactory;

    protected $table = 'users_units';

    protected $fillable = [
        'user_id',
        'unit_id',
        'status',
        'join_date',
        'leave_date',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => UserUnitStatusEnum::class,
    ];

    // Relations
}
