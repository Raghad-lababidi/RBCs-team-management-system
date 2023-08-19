<?php

namespace App\Models;

use App\Enums\SemesterEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'en_name',
        'year',
        'semester',
        'faculty_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'semester' => SemesterEnum::class,
    ];

    // Relations
    public function faculty()
    {
        return $this->belongsTo(Faculty::class);
    }
    
}
