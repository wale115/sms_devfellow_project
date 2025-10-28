<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

// this lets us use roles like SuperAdmin, Teacher etc
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{

//laravel tools
    use HasFactory, Notifiable, HasRoles;

    // fields we can fill when creating a user
    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    // fields we want to hide when showing user data
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // change some fields to proper types
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
