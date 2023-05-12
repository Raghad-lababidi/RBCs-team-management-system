<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FilledFormField extends Model
{
    use HasFactory;
    protected $table = 'filled_forms_fields';

    protected $fillable = [
        'is_checked',
        'text_value',
        'numeric_value',
        'date_time_value',
        'filled_form_id',
        'form_field_id',
        'selected_option_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'is_checked' => 'boolean',
    ];

    // Relations
}
