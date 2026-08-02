@extends('layouts.app')

@section('content')

<div class="container mt-4">

    <h2>
        📋 Minhas Reservas
    </h2>


    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif



    <div class="card shadow mt-4">

        <div class="card-body">


            <table class="table table-hover">


                <thead class="table-dark">

                    <tr>

                        <th>Data</th>

                        <th>Horário</th>

                        <th>Status</th>

                    </tr>

                </thead>


                <tbody>


                @forelse($reservas as $reserva)


                    <tr>

                        <td>
                            {{ \Carbon\Carbon::parse($reserva->horario->data)->format('d/m/Y') }}
                        </td>


                        <td>

                            {{ substr($reserva->horario->hora_inicio,0,5) }}

                            até

                            {{ substr($reserva->horario->hora_fim,0,5) }}

                        </td>


                        <td>

                            @if($reserva->status == 'reservado')

                                <span class="badge bg-primary">
                                    Reservado
                                </span>

                            @elseif($reserva->status == 'concluido')

                                <span class="badge bg-success">
                                    Concluído
                                </span>

                            @else

                                <span class="badge bg-danger">
                                    Cancelado
                                </span>

                            @endif

                        </td>


                    </tr>


                @empty


                    <tr>

                        <td colspan="3" class="text-center">

                            Você ainda não possui reservas.

                        </td>

                    </tr>


                @endforelse


                </tbody>


            </table>


        </div>

    </div>


</div>


@endsection