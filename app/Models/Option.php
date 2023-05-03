<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Option extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        
    ];

    // Relations
    public function fields() {
        return $this->belongsToMany('App\Models\FormField', 'options_form_fields', 'option_id','form_field_id');
    }
}
