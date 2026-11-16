@extends('layouts.aplicacion')

@section('titulo', 'Pista')

@can('create', App\Models\Pista::class)
	@section('acciones')
		<a href="{{ route('pistas.create') }}" class="btn btn-primary w-100">Añadir Pista</a>
	@endsection
@endcan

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
		{{-- Información de la pista --}}
		<div class="col-12">
			<div class="caja-contenido p-4">
				<h4 class="mb-0 d-flex flex-nowrap gap-2">
					<span>{{ $pista->nombre }}</span>
				</h4>

				<div class="caja-datos-reserva p-0 d-flex flex-row gap-3 flex-wrap my-4-5">
					<span class="badge-informacion"><p class="m-0"><strong>Tipo:</strong> {{ $pista->tipo }}</p></span>
					<span class="badge-informacion"><p class="m-0"><strong>Duración de Reserva:</strong> {{ $pista->duracion_reserva }} minutos</p></span>
					<span class="badge-informacion"><p class="m-0"><strong>Coste:</strong> {{ $pista->coste }}€</p></span>
				</div>

				<h5 class="mb-3">Acciones:</h5>
				<div class="caja-datos-reserva p-0 d-flex flex-row gap-3 flex-wrap">
					<a href="{{ route('pistas.index') }}" class="btn btn-primary">Volver a la Lista</a>

					<a href="{{ route('pistas.reservas.anteriores', $pista) }}" class="btn btn-secondary">Ver Reservas Anteriores</a>
					<a href="{{ route('pistas.reservas.futuras', $pista) }}" class="btn btn-secondary">Ver Próximas Reservas</a>

					<a href="{{ route('pistas.edit', $pista) }}" class="btn btn-secondary">Editar</a>

					<form id="delete-form" action="{{ route('pistas.destroy', $pista) }}" method="POST" style="display:inline-block;">
						@csrf
						@method('DELETE')
						<button type="submit" id="delete-button" class="btn btn-danger" onclick='eliminarElemento("Eliminar pista", "¿Desea eliminar la pista?", event);'>Eliminar</button>
					</form>
				</div>
			</div>
		</div>

		{{-- Horarios --}}
		<div class="col-md-6">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Horarios de Apertura</h5>
				</div>
				<div class="card-body">
					@if($pista->horarios->isEmpty())
						<p class="mb-0">No hay horarios definidos.</p>
					@else
						@foreach (['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'] as $idx => $label)
							@php $horasDia = $pista->horarios->where('dia_semana', $idx); @endphp
							@if($horasDia->isNotEmpty())
								<div class="mb-4">
									<h6 class="mb-3">{{ $label }}</h6>
									<div class="d-flex flex-row flex-wrap gap-3">
										@foreach($horasDia as $h)
											<div class="list-group-item px-0 d-flex justify-content-start gap-2 bg-transparent">
												<span class="badge-informacion px-2 py-1 fs-6">{{ \Carbon\Carbon::parse($h->hora_apertura)->format('H:i') }} - {{ \Carbon\Carbon::parse($h->hora_cierre)->format('H:i') }}</span>
											</div>
										@endforeach
									</div>
								</div>
							@endif
						@endforeach
					@endif
				</div>
			</div>
		</div>

		{{-- Fechas de Cierre --}}
		<div class="col-md-6">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Fechas de Cierre</h5>
				</div>
				<div class="card-body">
					@if($pista->cierres->isEmpty())
						<p class="mb-0">No hay cierres programados.</p>
					@else
						<ul class="list-group list-group-flush">
							@foreach($pista->cierres as $cierre)
								<li class="list-group-item px-0 bg-transparent">
									<strong>{{ \Carbon\Carbon::parse($cierre->fecha_cierre)->format('d/m/Y') }}</strong>
									@if($cierre->motivo)
										<span class="text-muted"> — {{ $cierre->motivo }}</span>
									@endif
								</li>
							@endforeach
						</ul>
					@endif
				</div>
			</div>
		</div>

		{{-- Reservas de hoy --}}
		<div class="col-12">
			<div class="card caja-carta">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Reservas de Hoy</h5>
				</div>
				<div class="card-body p-4-5">
					<div class="row g-4">
					@forelse ($reservasHoy as $reserva)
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
						<p class="mb-0">No hay reservas para hoy.</p>
					@endforelse
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
