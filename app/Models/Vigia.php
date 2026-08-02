<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Vigia extends Model
{

    protected $fillable = [

        'user_id',
        'horario_id',
        'inicio',
        'fim',
        'tempo_total',
        'status'

    ];


    public function usuario()
    {
        return $this->belongsTo(User::class);
    }


    public function horario()
    {
        return $this->belongsTo(Horario::class);
    }

}