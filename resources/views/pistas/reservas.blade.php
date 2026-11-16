@extends('layouts.aplicacion')

@section('titulo', $titulo)

@section('content')
<div class="container-fluid p-0">
    <div class="row g-4">
        @forelse ($reservas as $reserva)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="caja-contenido p-4">
                    <h6 class="mb-3 d-flex flex-nowrap gap-2">
                        <span>Reserva </span>
                        <span class="badge text-bg-success">{{ $reserva->id }}</span>
                    </h6>
                    <p class="mb-1"><span class="h6">Fecha:</span> {{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</p>
                    <p class="mb-1"><span class="h6">Horario:</span> {{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') }}</p>
                    <p class="mb-1"><span class="h6">Usuario:</span> {{ $reserva->user->name ?? 'Usuario eliminado' }}</p>
                    <p class="mb-2"><span class="h6">Estado:</span> {{ $reserva->estado }}</p>
                    <a href="{{ route('reservas.show', $reserva) }}" class="btn btn-primary btn-sm mt-1 w-100">Ver Detalles</a>
                </div>
            </div>
        @empty
            <p class="mb-0">No hay reservas.</p>
        @endforelse
    </div>

    {{ $reservas->links() }}

    <a href="{{ route('pistas.show', $pista) }}" class="btn btn-primary mt-4">Volver a la Pista</a>
</div>
@endsection