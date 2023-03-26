<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserBusiness extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'file',
        'linke',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        
    ];

    // Relations
}
