<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function libraryBooks()
    {
        return $this->belongsToMany(Book::class, 'libraries')
                    ->withPivot('category')
                    ->withTimestamps();
    }

    // Kalau nanti kamu ingin fitur favorit, ini bisa diaktifkan:
    // public function favorites()
    // {
    //     return $this->belongsToMany(Book::class, 'favorites');
    // }
}
