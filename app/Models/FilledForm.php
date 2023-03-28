<?php

namespace App\Models;

use App\Enums\FilledFormStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilledForm extends Model
{
    use HasFactory;

    protected $fillable = [
        'fill_date',
        'status',
        'form_id',
        'user_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => FilledFormStatusEnum::class,
        'fill_date' => 'datetime:Y-m-d',
    ];

    // Relations
}
