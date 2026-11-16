@extends('layouts.aplicacion')

@section('titulo', 'Reserva')

@section('acciones')
	<a href="{{ route('reservas.search') }}" class="btn btn-primary w-100">Reservar</a>
@endsection

@if (session('success'))
	@push('scripts-especificos')
		<script src="{{ asset('assets/js/notificaciones/notificacionAccion.js') }}"></script>
		<script>
			notificacionAccion('success', '{{ session('success') }}');
		</script>
	@endpush
@endif

@push('scripts-especificos')
	<script src="{{ asset('assets/js/alertas/eliminarElemento.js') }}"></script>
@endpush


@section('content')
<div class="container-fluid reserva-datos p-0">
	<div class="row g-4">
		<div class="col-12">
			<div class="caja-contenido p-4">
				<h4 class="mb-0 d-flex flex-nowrap gap-2"><span>Reserva </span><span class="badge text-bg-success">{{ $reserva->id }}</span></h4>

				<div class="caja-datos-reserva p-0 d-flex flex-row gap-3 flex-wrap my-4-5">
					@if ($reserva->torneoPartido)
						<span class="badge-informacion"><p class="m-0"><strong>Torneo: </strong>{{ $reserva->torneoPartido->torneo->nombre }}</p></span>
					@endif
					@if ($reserva->pista)
						<span class="badge-informacion"><p class="m-0"><strong>Pista:</strong> {{ $reserva->pista->nombre }}</p></span>
					@else
						<span class="badge-informacion"><p class="m-0"><strong>Pista:</strong> Pista eliminada</p></span>
					@endif
					<span class="badge-informacion"><p class="m-0"><strong>Fecha de Reserva:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</p></span>
					<span class="badge-informacion"><p class="m-0"><strong>Hora de Inicio:</strong> {{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') }}</p></span>
					<span class="badge-informacion"><p class="m-0"><strong>Hora de Fin:</strong> {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') }}</p></span>
					<span class="badge-informacion"><p class="m-0"><strong>Estado:</strong> {{ $reserva->estado }}</p></span>
					@if ($reserva->user)
						<span class="badge-informacion"><p class="m-0"><strong>Usuario:</strong> {{ $reserva->user->name }}</p></span>
					@else
						<span class="badge-informacion"><p class="m-0"><strong>Usuario:</strong> Usuario eliminado</p></span>
					@endif
					<span class="badge-informacion"><p class="m-0"><strong>Tipo de Partido: </strong>
					@if($reserva->tipo_partido)
						{{ ucfirst($reserva->tipo_partido) }}</p>
					@else
						Por determinar</p>
					@endif
					</span>
				</div>

				<h5 class="mb-3">Acciones:</h5>
				<div class="caja-datos-reserva p-0 d-flex flex-row gap-3 flex-wrap">

					<a href="{{ route('reservas.index') }}" class="btn btn-primary">Volver a Mis Reservas</a>

					@can('cancel', $reserva)
					<form id="delete-form" action="{{ route('reservas.cancel', $reserva) }}" method="POST">
						@csrf
						@method('DELETE')
						<button type="submit" id="delete-button" class="btn btn-danger" onclick='eliminarElemento("Cancelar reserva", "¿Desea cancelar la reserva?", event, "Cancelar", "Volver");'>Cancelar Reserva</button>
					</form>
					@endcan

					@can('addPlayers', $reserva)
						<a href="{{ route('reservas.addPlayers', $reserva) }}" class="btn btn-primary">Añadir/Editar Jugadores y Resultado</a>
					@endcan

					@if ($reserva->torneoPartido)
						<a href="{{ route('torneos.show', $reserva->torneoPartido->torneo_id) }}" class="btn btn-secondary">Ir al Torneo</a>
					@endif

					@can('view', $reserva->pista)
						<a href="{{ route('pistas.show', $reserva->pista) }}" class="btn btn-secondary">Ver Pista</a>
					@endcan
				</div>
			</div>
		</div>

		@if($reserva->jugadores->count() > 0)
		<div class="col-md-6">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Jugadores</h5>
				</div>
				<div class="card-body d-flex flex-column gap-3">
					@foreach($reserva->jugadores as $jugador)
						<h6 class="mb-0 d-flex flex-nowrap gap-2"><span>{{ $jugador->nombre }} </span><span class="badge text-bg-secondary">({{ $jugador->es_local ? 'Local' : 'Visitante' }})</span></h6>
					@endforeach
				</div>
			</div>
		</div>
		@endif

		@if($reserva->sets->count() > 0)
		<div class="col-md-6">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Resultado</h5>
				</div>
				<div class="card-body d-flex flex-column gap-2">
					@foreach($reserva->sets as $set)
						<h6 class="mb-0 d-flex flex-nowrap gap-2"><span>Set {{ $set->set_numero }}: </span><span class="badge text-bg-success">{{ $set->resultado_local }} - {{ $set->resultado_visitante }}</span></h6>
					@endforeach
				</div>
			</div>
		</div>
		@endif
	</div>
</div>
@endsection
