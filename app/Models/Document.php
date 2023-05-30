<?php

namespace App\Models;

use App\Enums\DocumentTypeEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class Document extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'grant_date',
        'type',
        'file',
        'user_id',
    ];

    protected $hidden = [
        
    ];

    protected $casts = [
        'type' => DocumentTypeEnum::class,
        'grant_date' => 'datetime:Y-m-d',
    ];

    // Relations
    
    public function user()
    {
        return $this->belongsto(User::class);
    }
}
