<?php

namespace App\Models;

use App\Enums\ActivityStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description', 
        'expected_start_date',
        'actual_start_date', 
        'expected_end_date', 
        'actual_end_date',
        'status', 
        'team_id',
        
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => ActivityStatusEnum::class,
        'start_date' => 'datetime:Y-m-d',
        'expected_end_date' => 'datetime:Y-m-d',
        'actual_end_date' => 'datetime:Y-m-d', 
    ];

    // Relations
    public function tasks()
    {
        return $this->hasMany(Task::class);
    }
}
