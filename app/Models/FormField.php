<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'index',
        'is_optional',
        'form_group_id',
        'field_type_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'is_optional' => 'boolean',
    ];

    // Relations
    public function options() {
        return $this->belongsToMany('App\Models\Option', 'options_form_fields', 'form_field_id', 'option_id');
    }

    public function type() {
        return $this->belongsTo('App\Models\FieldType','field_type_id');
    }
}
