<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Horario extends Model
{
    use HasFactory;

    protected $table = 'horarios';

    protected $fillable = [
        'data',
        'hora_inicio',
        'hora_fim',
        'status'
    ];

   public function reservas()
{
    return $this->hasMany(Reserva::class);
}
}