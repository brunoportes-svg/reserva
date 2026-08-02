@extends('layouts.app')

@section('content')

<div class="container">

    <h2 class="mb-4">Editar Horário</h2>

    <form action="{{ route('horarios.update', $horario->id) }}" method="POST">

        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Data</label>
            <input
                type="date"
                name="data"
                class="form-control"
                value="{{ $horario->data }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Hora Inicial</label>
            <input
                type="time"
                name="hora_inicio"
                class="form-control"
                value="{{ $horario->hora_inicio }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Hora Final</label>
            <input
                type="time"
                name="hora_fim"
                class="form-control"
                value="{{ $horario->hora_fim }}"
                required
            >
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>

            <select name="status" class="form-select">

                <option value="livre"
                    {{ $horario->status == 'livre' ? 'selected' : '' }}>
                    Livre
                </option>

                <option value="reservado"
                    {{ $horario->status == 'reservado' ? 'selected' : '' }}>
                    Reservado
                </option>

                <option value="em_vigia"
                    {{ $horario->status == 'em_vigia' ? 'selected' : '' }}>
                    Em Vigia
                </option>

                <option value="finalizado"
                    {{ $horario->status == 'finalizado' ? 'selected' : '' }}>
                    Finalizado
                </option>

            </select>

        </div>

        <button type="submit" class="btn btn-primary">
            Salvar Alterações
        </button>

        <a href="{{ route('horarios.index') }}" class="btn btn-secondary">
            Cancelar
        </a>

    </form>

</div>

@endsection