<?php

namespace App\Models;

use App\Enums\UserTeamStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTeam extends Model
{
    use HasFactory;

    protected $fillable = [
        'points_count',
        'job_title',
        'status',
        'user_id',
        'team_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => UserTeamStatusEnum::class,
    ];

    // Relations
}
