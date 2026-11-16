@extends('layouts.aplicacion')

@section('titulo', 'Detalles del Torneo')

@section('acciones')
	<a href="{{ route('torneos.create') }}" class="btn btn-primary w-100">Crear Torneo</a>
@endsection

@push('scripts-especificos')
	<script src="{{ asset('assets/js/alertas/eliminarElemento.js') }}"></script>
@endpush

@if (session('success'))
	@push('scripts-especificos')
		<script src="{{ asset('assets/js/notificaciones/notificacionAccion.js') }}"></script>
		<script>
			notificacionAccion('success', '{{ session('success') }}');
		</script>
	@endpush
@endif

@section('content')
<div class="container-fluid p-0">
	<div class="row g-4">
		<div class="col-12">
			<div class="caja-contenido p-4">

				<div class="mb-3">
					<label class="form-label h5">Nombre</label>
					<p>{{ $torneo->nombre }}</p>
				</div>

				<div class="mb-3">
					<label class="form-label h5">Jugadores Inscritos</label>
					@if($torneo->jugadores_torneo->isEmpty())
						<p class="text-muted">Aún no hay jugadores inscritos en este torneo.</p>
					@else
						<div class="p-0 d-flex flex-row gap-3 flex-wrap my-2">
							@foreach($torneo->jugadores_torneo as $user)
								<span class="badge-informacion">{{ $user->name }}</span>
							@endforeach
						</div>
					@endif
				</div>

				@if($torneo->hayGanador())
					<div class="mb-3">
						<label class="form-label h5">Ganador</label>
						<span class="badge-informacion"><strong>{{ $torneo->hayGanador() }}</strong></span>
					</div>
				@endif

				<h4 class="mt-5 mb-3">Partidos</h4>
				@if($torneo->partidos->isEmpty())
					<p class="text-muted">Aún no se han generado partidos para este torneo.</p>
				@else
					@foreach($gruposPorRonda as $numRonda => $partidosDeRonda)
						<h5 class="mt-4">Ronda {{ $numRonda }}</h5>
						<div class="row g-4">
							@foreach($partidosDeRonda as $partido)
								<div class="col-12 col-md-6 col-xl-4">
									<div class="card caja-carta h-100 p-1">
										<div class="card-body d-flex flex-column gap-0">
											<p class="mb-2 h6">Jugador 1: {{ $partido->participanteA?->user->name ?? '—' }}</p>
											<p class="mb-2 h6">Jugador 2: {{ $partido->participanteB?->user->name ?? '—' }}</p>
											@php $reserva = $partido->reserva; @endphp
											@if($reserva)
												<p class="mb-2"><strong>Estado:</strong> 
													@if($reserva->estado === 'Cancelada') <span class="badge bg-danger">Reserva Cancelada</span>
													@elseif($reserva->estado === 'Pendiente') <span class="badge bg-warning">Esperando partido</span>
													@elseif($reserva->estado === 'En juego') <span class="badge bg-info">Partido en juego</span>
													@elseif($reserva->estado === 'Jugada')
														@if($reserva->calcularGanador() === 'empate') Empate
														@elseif($reserva->calcularGanador() === 'local') Ganado por <span class="badge bg-success"> {{ $reserva->jugadores->where('es_local', true)->first()->nombre }}</span>
														@else Ganado por <span class="badge bg-success">{{ $reserva->jugadores->where('es_local', false)->first()->nombre }}</span>
														@endif
													@else <span class="text-muted">Estado desconocido</span> @endif
												</p>
											@else
												<p class="mb-1"><strong>Estado:</strong> <span class="text-muted">Esperando reserva</span></p>
											@endif
											<div class="mt-3 d-flex flex-column gap-2">
												@can('reservar', $torneo)
													@if(!$partido->reserva || $partido->reserva->estado === 'Cancelada')
														<form action="{{ route('reservas.search') }}" method="POST">
															@csrf
															<input type="hidden" name="torneo_id" value="{{ $torneo->id }}">
															<input type="hidden" name="partido_id" value="{{ $partido->id }}">
															@if($partido->participanteA)
																<input type="hidden" name="participante_local_id" value="{{ $partido->participanteA->user->id }}">
															@endif
															@if($partido->participanteB)
																<input type="hidden" name="participante_visitante_id" value="{{ $partido->participanteB->user->id }}">
															@endif
															<button type="submit" class="btn btn-primary w-100">Reservar Pista</button>
														</form>
													@else
														<a href="{{ route('reservas.show', $partido->reserva) }}" class="btn btn-outline-primary w-100">Ver Reserva</a>
													@endif
												@endcan
											</div>
										</div>
									</div>
								</div>
							@endforeach
						</div>
					@endforeach
				@endif

				@can('nextRound', $torneo)
					@if($todosJugados)
						<form action="{{ route('torneos.proximaRonda', $torneo) }}" method="POST" class="mt-4">
							@csrf
							<button type="submit" class="btn btn-primary mt-3">Crear Partidos Ronda {{ $ultimaRonda + 1 }}</button>
						</form>
					@endif
				@endcan

				@can('delete', $torneo)
					<div class="mt-5">
						<form id="delete-form" action="{{ route('torneos.destroy', $torneo) }}" method="POST">
							@csrf
							@method('DELETE')
							<button type="submit" class="btn btn-danger" onclick='eliminarElemento("Eliminar torneo", "¿Desea eliminar el torneo?", event);'>Eliminar</button>
						</form>
					</div>
				@endcan

				<a href="{{ route('torneos.index') }}" class="btn btn-primary mt-3">Volver al listado</a>
			</div>
		</div>
	</div>
</div>
@endsection
