<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use App\Models\Reserva;
use Illuminate\Support\Facades\Auth;

class ReservaController extends Controller
{

    public function reservar($id)
    {
        $horario = Horario::findOrFail($id);


        if($horario->status != 'livre')
        {
            return back()->with('erro','Horário indisponível.');
        }


        Reserva::create([

            'user_id' => Auth::id(),

            'horario_id' => $horario->id,

            'status' => 'reservado'

        ]);


        $horario->update([

            'status' => 'reservado'

        ]);


        return redirect()
            ->route('horarios.index')
            ->with('success','Horário reservado!');
    }



    public function minhasReservas()
    {

        $reservas = Reserva::where('user_id', Auth::id())
            ->with('horario')
            ->get();


        return view('reservas', compact('reservas'));

    }

}