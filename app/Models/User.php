<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // 👇 le decimos a Laravel que este modelo usa la tabla "usuarios"
    protected $table = 'usuarios';

    // 👇 estos son los campos que se pueden llenar en masa
    protected $fillable = [
        'nombre',   // ⚡ usa "name" porque Breeze y Auth esperan este campo
        'email',
        'password',
        'rol',
    ];

    // 👇 ocultamos password y token
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // 👇 definimos casteos
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
