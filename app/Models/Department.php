<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Department extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'created_date',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'created_date' => 'datetime:Y-m-d',
    ];

    // Relations
    public function units()
    {
        return $this->hasMany(Unit::class);
    }

}
