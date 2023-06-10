<?php

namespace App\Models;

use App\Enums\SemesterEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VolunteerYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'academic_year',
        'semester',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'semester' => SemesterEnum::class,
    ];

    // Relations
}
