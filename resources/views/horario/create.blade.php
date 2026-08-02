@extends('layouts.app')

@section('content')

<h2>Novo Horário</h2>

<form method="POST"
action="{{ route('horarios.store') }}">

@csrf

<div class="mb-3">

<label>Data</label>

<input type="date"
name="data"
class="form-control">

</div>

<div class="mb-3">

<label>Hora Inicial</label>

<input type="time"
name="hora_inicio"
class="form-control">

</div>

<div class="mb-3">

<label>Hora Final</label>

<input type="time"
name="hora_fim"
class="form-control">

</div>

<button class="btn btn-success">

Salvar

</button>

</form>

@endsection