<?php

namespace App\Models;

use App\Enums\FieldTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FieldType extends Model
{
    use HasFactory;

    protected $fillable = [
      'name',  
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
      'name' => FieldTypeEnum::class,
    ];

    // Relations
}
