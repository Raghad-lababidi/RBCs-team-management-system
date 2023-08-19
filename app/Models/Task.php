<?php

namespace App\Models;

use App\Enums\TaskStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'index',
        'type',
        'expected_start_date',
        'days_needed_count',
        'expected_end_date',
        'actual_end_date',
        'note',
        'status',
        'give_point',
        'activity_id',
        'user_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => TaskStatusEnum::class,
        'expected_start_date' => 'datetime:Y-m-d',
        'expected_end_date' => 'datetime:Y-m-d',
        'actual_end_date' => 'datetime:Y-m-d',
    ];

    // Relations

    public function user()
    {
        return $this->belongsto(User::class);
    }
}
