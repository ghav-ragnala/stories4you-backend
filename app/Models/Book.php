<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'author',
        'synopsis',
        'image_url',
        'type',
        'genre',
        'rating',
        'readers',
        'status',
        'chapters',
    ];

    public function users()
    {
        return $this->belongsToMany(User::class, 'libraries')
                    ->withTimestamps();
    }
}
