@extends('layouts.app')

@section('content')

<div class="container mt-4">


    <div class="d-flex justify-content-between align-items-center mb-4">

        <h2>
            🚓 Horários de Vigia
        </h2>


        @if(auth()->user()->isAdmin())

            <a href="{{ route('horarios.create') }}"
               class="btn btn-primary">

                + Criar Horário

            </a>

        @endif


    </div>



    {{-- Mensagens --}}

    @if(session('success'))

        <div class="alert alert-success">
            {{ session('success') }}
        </div>

    @endif


    @if(session('erro'))

        <div class="alert alert-danger">
            {{ session('erro') }}
        </div>

    @endif




    <div class="card shadow">

        <div class="card-body">


            <table class="table table-hover align-middle">


                <thead class="table-dark">

                    <tr>

                        <th>Data</th>

                        <th>Horário</th>

                        <th>Status</th>

                        <th>Ações</th>

                    </tr>

                </thead>



                <tbody>


                @forelse($horarios as $horario)


                    <tr>


                        <td>

                            {{ \Carbon\Carbon::parse($horario->data)->format('d/m/Y') }}

                        </td>



                        <td>

                            {{ substr($horario->hora_inicio,0,5) }}

                            -

                            {{ substr($horario->hora_fim,0,5) }}

                        </td>




                        <td>


                            @if($horario->status == 'livre')

                                <span class="badge bg-success">
                                    Livre
                                </span>


                            @elseif($horario->status == 'reservado')

                                <span class="badge bg-primary">
                                    Reservado
                                </span>


                            @elseif($horario->status == 'em_vigia')

                                <span class="badge bg-warning text-dark">
                                    Em Vigia
                                </span>


                            @else

                                <span class="badge bg-secondary">
                                    Finalizado
                                </span>


                            @endif


                        </td>





                        <td>


                            {{-- MORADOR RESERVA --}}

                            @if($horario->status == 'livre')


                                <form action="{{ route('reservar',$horario->id) }}"
                                      method="POST"
                                      style="display:inline">

                                    @csrf


                                    <button class="btn btn-success btn-sm">

                                        Reservar

                                    </button>


                                </form>


                            @endif






                            {{-- ADMINISTRADOR --}}

                            @if(auth()->user()->isAdmin())


                                <a href="{{ route('horarios.edit',$horario->id) }}"
                                   class="btn btn-warning btn-sm">

                                    Editar

                                </a>




                                <form action="{{ route('horarios.destroy',$horario->id) }}"
                                      method="POST"
                                      style="display:inline">


                                    @csrf

                                    @method('DELETE')


                                    <button class="btn btn-danger btn-sm"
                                    onclick="return confirm('Excluir horário?')">


                                        Excluir


                                    </button>


                                </form>



                            @endif





                            {{-- INICIAR VIGIA --}}

                            @if($horario->status == 'reservado')


                                <form action="{{ route('vigia.iniciar',$horario->id) }}"
                                      method="POST"
                                      style="display:inline">

                                    @csrf


                                    <button class="btn btn-warning btn-sm">

                                        Iniciar Vigia

                                    </button>


                                </form>


                            @endif






                            {{-- FINALIZAR VIGIA --}}

                            @if($horario->status == 'em_vigia')


                                <form action="{{ route('vigia.finalizar',$horario->id) }}"
                                      method="POST"
                                      style="display:inline">


                                    @csrf


                                    <button class="btn btn-dark btn-sm">

                                        Finalizar

                                    </button>


                                </form>


                            @endif



                        </td>



                    </tr>



                @empty


                    <tr>

                        <td colspan="4" class="text-center">

                            Nenhum horário cadastrado.

                        </td>

                    </tr>


                @endforelse



                </tbody>


            </table>


        </div>


    </div>


</div>


@endsection