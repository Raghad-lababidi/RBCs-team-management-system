<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Team extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'members_count',
        'academic_year',
        'subject_id',
        'status',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
    ];

    public function getAcademicYearAttribute($value)
    {
        return json_decode($value);
    }

    // Relations

    public function users()
    {
        return $this->belongstoMany(User::class,'users_teams', 'team_id', 'user_id')->withPivot(['job_title', 'status', 'is_leader', 'points_count']);
    }

    public function subject()
    {
        return $this->belongsto(Subject::class);
    }
}
