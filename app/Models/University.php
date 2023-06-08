<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class University extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'city',
        'join_date',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'join_date' => 'datetime:Y-m-d',
    ];

    // Relations
    public function faculties()
    {
        return $this->belongstoMany(Faculty::class,'university_faculties');
    }

}
