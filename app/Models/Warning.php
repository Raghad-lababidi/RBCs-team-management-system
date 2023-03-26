<?php

namespace App\Models;

use App\Enums\WarningTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Warning extends Model
{
    use HasFactory;

    protected $fillable = [
        'reason',
        'description',
        'date',
        'type',
        'user_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'type' => WarningTypeEnum::class,
        'date' => 'datetime:Y-m-d',
    ];

    // Relations
}
