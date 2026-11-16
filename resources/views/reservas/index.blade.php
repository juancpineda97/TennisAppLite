@extends('layouts.aplicacion')

@section('titulo', 'Mis Reservas')

@section('acciones')
	<a href="{{ route('reservas.search') }}" class="btn btn-primary w-100">Reservar</a>
@endsection

@push('css-especificos')
	@vite('resources/css/mis-reservas.css')
@endpush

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
<div class="mis-reservas">
    <div class="row g-4">
		@forelse($reservas as $reserva)
			<div class="col-12 col-md-6 col-xl-4">
				{{-- Tarjeta de reserva --}}
				<div class="card caja-carta h-100">
					<div class="card-header py-2-5">
						<h6 class="mb-0 d-flex flex-nowrap gap-2"><span>Reserva </span><span class="badge text-bg-success">{{ $reserva->id }}</span></h6>
					</div>
					<div class="card-body d-flex flex-column gap-0">

						<p class="mb-1"><strong>Pista:</strong> {{ $reserva->pista->nombre ?? 'Pista eliminada' }}</p>
						<p class="mb-1"><strong>Fecha:</strong> {{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</p>
						<p class="mb-1"><strong>Hora Inicio:</strong> {{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') }}</p>
						<p class="mb-1"><strong>Hora Fin:</strong> {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') }}</p>
						<p class="mb-1"><strong>Tipo de Partido:</strong> {{ $reserva->tipo_partido ? ucfirst($reserva->tipo_partido) : 'Por determinar' }}</p>
						<p class="mb-2"><strong>Estado:</strong> {{ $reserva->estado }}</p>

						<div class="d-flex flex-grow-1 flex-nowrap flex-column justify-content-end gap-2 mt-2">
							<a href="{{ route('reservas.show', $reserva) }}" class="btn btn-primary btn-sm">Ver Detalles</a>

							@can('cancel', $reserva)
								@if ($reserva->estado == 'Pendiente')
									<form action="{{ route('reservas.cancel', $reserva) }}" method="POST">
										@csrf
										@method('DELETE')
										<button type="submit" class="btn btn-outline-primary btn-sm w-100"
											onclick='eliminarElemento("Cancelar reserva", "¿Desea cancelar la reserva?", event, "Cancelar", "Volver");'>
											Cancelar
										</button>
									</form>
								@endif
							@endcan

							@if ($reserva->torneoPartido)
								<a href="{{ route('torneos.show', $reserva->torneoPartido->torneo_id) }}" class="btn btn-outline-primary btn-sm">Ver Torneo</a>
							@endif
						</div>
					</div>
				</div>
			</div>
		@empty
			<div class="col-12 text-center">
				<div class="alert alert-info">No tienes reservas.</div>
			</div>
		@endforelse
	</div>

    {{ $reservas->links() }}
</div>
@endsection
