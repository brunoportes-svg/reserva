@extends('layouts.app')

@section('content')

<h2>Horários Disponíveis</h2>

<table class="table table-striped">

<thead>

<tr>

<th>Data</th>

<th>Início</th>

<th>Fim</th>

<th>Status</th>

<th></th>

</tr>

</thead>

<tbody>

@foreach($horarios as $horario)

<tr>

<td>{{ $horario->data }}</td>

<td>{{ $horario->hora_inicio }}</td>

<td>{{ $horario->hora_fim }}</td>

<td>

@if($horario->status == 'livre')

<form action="{{ route('reservar',$horario->id) }}" method="POST">

    @csrf

    <button class="btn btn-success">

        Reservar

    </button>

</form>

@else

<span class="badge bg-danger">

Reservado

</span>

@endif

</td>

</tr>

@endforeach

</tbody>

</table>

@endsection