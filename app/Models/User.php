<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role' // Tambahkan ini agar bisa diisi
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];
}
