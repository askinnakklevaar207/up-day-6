<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'type',
        'duration_hours',
        'price',
        'image'
    ];

    public function application():HasMany {
        return $this->hasMany(Application::class);
    }
    
    public function reviews():HasMany {
        return $this->hasMany(Review::class);
    }
    
}
