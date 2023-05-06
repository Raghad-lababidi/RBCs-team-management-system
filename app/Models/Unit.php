<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Permission\Models\Role;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'department_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        
    ];

    // Relations
    public function department()
    {
        return $this->belongsTo(Department::class);
    }

    public function roles()
    {
        return $this->hasMany(Role::class);
    }
}
