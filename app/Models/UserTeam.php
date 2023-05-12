<?php

namespace App\Models;

use App\Enums\UserTeamStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTeam extends Model
{
    use HasFactory;

    protected $table = 'users_teams';

    protected $fillable = [
        'points_count',
        'job_title',
        'status',
        'user_id',
        'team_id',
        'is_leader',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => UserTeamStatusEnum::class,
        'is_leader' => 'boolean',
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function team()
    {
        return $this->belongsTo(Team::class);
    }
}
