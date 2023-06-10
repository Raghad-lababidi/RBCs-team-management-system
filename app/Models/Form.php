<?php

namespace App\Models;

use App\Enums\FormStatusEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Form extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'image',
        'status',
        'is_template',
        'form_type_id',
        'user_id',
        'expired_date',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'status' => FormStatusEnum::class,
        'is_template' => 'boolean',
    ];

    // Relations

    public function groups() {
        return $this->hasMany('App\Models\FormGroup','form_id');
    }

    public function filledForms() {
        return $this->hasMany('App\Models\FilledForm', 'form_ids');
    }

    public function formType() {
        return $this->belongsTo('App\Models\FormType');
    }

    public function user() {
        return $this->belongsTo('App\Models\User','user_id');
    }
}
