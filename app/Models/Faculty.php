<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'join_date',
        'university_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'join_date' => 'datetime:Y-m-d',
    ];

    // Relations
}
