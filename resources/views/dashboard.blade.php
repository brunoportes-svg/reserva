@extends('layouts.app')

@section('content')

<h2>Bem-vindo!</h2>

<div class="row mt-4">

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h4>

<i class="bi bi-calendar-event"></i>

</h4>

<h5>Horários</h5>

<a href="/horarios" class="btn btn-primary">

Ver Horários

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h4>

<i class="bi bi-clock-history"></i>

</h4>

<h5>Minhas Reservas</h5>

<a href="/reservas" class="btn btn-success">

Visualizar

</a>

</div>

</div>

</div>

<div class="col-md-4">

<div class="card shadow">

<div class="card-body text-center">

<h4>

<i class="bi bi-person-circle"></i>

</h4>

<h5>Perfil</h5>

<a href="#" class="btn btn-secondary">

Meu Perfil

</a>

</div>

</div>

</div>

</div>

@endsection