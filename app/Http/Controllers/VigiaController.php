<?php

namespace App\Http\Controllers;


use App\Models\Vigia;
use App\Models\Horario;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;


class VigiaController extends Controller
{


    public function iniciar($id)
    {

        $horario = Horario::findOrFail($id);


        $vigia = Vigia::create([

            'user_id'=>Auth::id(),

            'horario_id'=>$horario->id,

            'inicio'=>Carbon::now(),

            'status'=>'em_vigia'

        ]);


        $horario->update([

            'status'=>'em_vigia'

        ]);


        return back()
        ->with('success','Vigia iniciada!');

    }



    public function finalizar($id)
    {


        $vigia = Vigia::where('horario_id', $id)
            ->where('status', 'em_vigia')
            ->firstOrFail();

        $inicio = Carbon::parse($vigia->inicio);
        $fim = Carbon::now();


        $tempo = $inicio->diffInMinutes($fim);



        $vigia->update([

            'fim'=>$fim,

            'tempo_total'=>$tempo,

            'status'=>'finalizado'

        ]);



        $vigia->horario->update([

            'status'=>'finalizado'

        ]);



        return back()
        ->with('success','Vigia finalizada!');


    }


}   