<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    protected $fillable=[
        'user_id',
        'horario_id',
        'status'
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class,'user_id');
    }

    public function horario()
    {
        return $this->belongsTo(Horario::class);
    }
}