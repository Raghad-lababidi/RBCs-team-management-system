<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Faculty extends Model
{
    use HasFactory;

    protected $fillable = [
        'id',
        'name',
        'join_date',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'join_date' => 'datetime:Y-m-d',
    ];

    // Relations
    public function university()
    {
        return $this->belongsTo(University::class);
    }

    public function subjects()
    {
        return $this->hasMany(Subject::class);
    }

    public function universities()
    {
        return $this->belongstoMany(University::class,'university_faculties');
    }
}
