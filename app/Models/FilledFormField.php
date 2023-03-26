<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilledFormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_checked',
        'text_value',
        'numeric_value',
        'date_time_value',
        'filled_form_id',
        'form_filled_id',
        'selected_option_id',
        'user_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    // Relations
}
