<?php

namespace App\Http\Controllers;

use App\Models\Horario;
use Illuminate\Http\Request;

class HorarioController extends Controller
{
    public function index()
    {
        $horarios = Horario::orderBy('data')
            ->orderBy('hora_inicio')
            ->get();

        return view('horario.index', compact('horarios'));
    }

    public function create()
    {
        return view('horario.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'data' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fim' => 'required',
        ]);

        Horario::create([
            'data' => $request->data,
            'hora_inicio' => $request->hora_inicio,
            'hora_fim' => $request->hora_fim,
            'status' => 'livre'
        ]);

        return redirect()->route('horarios.index')
            ->with('success', 'Horário criado com sucesso!');
    }

    public function edit(Horario $horario)
    {
        return view('horario.edit', compact('horario'));
    }

    public function update(Request $request, Horario $horario)
    {
        $request->validate([
            'data' => 'required|date',
            'hora_inicio' => 'required',
            'hora_fim' => 'required',
        ]);

        $horario->update($request->all());

        return redirect()->route('horarios.index')
            ->with('success', 'Horário atualizado!');
    }

    public function destroy(Horario $horario)
    {
        $horario->delete();

        return redirect()->route('horarios.index')
            ->with('success', 'Horário removido!');
    }
}