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
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        
    ];

    // Relations

    public function users()
    {
        return $this->belongstoMany(User::class,'users_teams');
    }
}
