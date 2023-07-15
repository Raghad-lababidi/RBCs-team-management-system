<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Honoring extends Model
{
    use HasFactory;

    protected $fillable = [
        'reason',
        'description',
        'date',
        'user_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'date' => 'datetime:Y-m-d',
    ];

    // Relations
}
