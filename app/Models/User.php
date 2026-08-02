<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;


    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];


    protected $hidden = [
        'password',
        'remember_token',
    ];


    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }


    // Verifica se o usuário é administrador
    public function isAdmin()
    {
        return $this->role === 'admin';
    }


    // Reservas feitas pelo usuário
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }


    // Vigias feitas pelo usuário
    public function vigias()
    {
        return $this->hasMany(Vigia::class);
    }

}