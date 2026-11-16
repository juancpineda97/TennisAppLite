@extends('layouts.aplicacion')

@section('titulo', 'Editar Reserva')

@push('scripts-especificos')
	<script src="{{ asset('assets/js/alertas/eliminarElemento.js') }}"></script>
	<script src="{{ asset('assets/js/alertas/confirmarCambioTipoPartido.js') }}"></script>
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
<div class="container-fluid reserva-jugadores p-0">
	@if($reserva->jugadores->isNotEmpty())
		<div class="row g-4">
			<div class="col-12 col-xl-6">
				<div class="card caja-carta">
					<div class="card-header py-2-5">
						<h5 class="mb-0">Jugadores de la Reserva</h5>
					</div>
					<div class="card-body p-4">
						<ul class="list-group mb-3">
							@foreach($reserva->jugadores as $jugador)
								<li class="list-group-item d-flex justify-content-between align-items-center">
									<strong>{{ $jugador->nombre }}</strong>
									<span class="badge bg-secondary">{{ $jugador->es_local ? 'Local' : 'Visitante' }}</span>
								</li>
							@endforeach
						</ul>
					
						@can('changePlayers', $reserva)
							<form id="delete-form" action="{{ route('reservas.eliminarJugadores', $reserva) }}" method="POST">
								@csrf
								@method('DELETE')
								<button id="delete" type="submit" class="btn btn-danger"
									onclick='eliminarElemento("Eliminar jugadores", "¿Desea eliminar los jugadores de la reserva y volver a introducirlos?", event, "Eliminar", "Cancelar");'>
									Eliminar Jugadores y Volver a Introducir
								</button>
							</form>
						@endcan
					</div>
				</div>
			</div>

			<div class="col-12 col-xl-6">
				<div class="card caja-carta">
					<div class="card-header py-2-5">
						<h5 class="mb-0">Agregar Sets</h5>
					</div>
					<div class="card-body p-4">
						@livewire('add-sets', ['reserva' => $reserva])
					</div>
				</div>
			</div>
		</div>
	@else
		@can('changePlayers', $reserva)
			@livewire('search-user', ['reserva' => $reserva])
		@endcan
	@endif

	{{-- Botón Volver --}}
	<a href="{{ route('reservas.show', $reserva) }}" class="btn btn-primary mt-4">Volver a Detalles de la Reserva</a>
</div>
@endsection
