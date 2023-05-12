<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FormGroup extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'index',
        'description',
        'form_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        
    ];

    // Relations

    public function form() {
        return $this->belongsTo('App\Models\Form');
    }

    public function fields() {
        return $this->hasMany('App\Models\FormField');
    }
}
