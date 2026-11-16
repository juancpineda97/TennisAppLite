{{-- resources/views/reservas/search.blade.php --}}
@extends('layouts.aplicacion')

@section('titulo', 'Buscar Reserva')

@push('css-especificos')
	@vite('resources/css/resultados-busqueda-reserva.css')
@endpush

@push('scripts-especificos')
	<script src="{{ asset('assets/js/alertas/confirmarReserva.js') }}"></script>
@endpush

@section('content')
<div class="container-fluid p-0 busqueda-reservas">
    {{-- Errores de validación --}}
    @include('partials.errors')

    {{-- FORMULARIO --}}
	<div class="container-fluid caja-contenido formulario-busqueda-reservas m-0 p-4">
		<form action="{{ route('reservas.search') }}" method="POST" class="d-flex flex-column flex-md-row justify-content-center align-items-stretch align-items-md-end">
		@csrf
		<div class="mb-3 me-md-3 mb-md-0 flex-grow-1">
			<label for="fecha_reserva" class="form-label h4 mb-3">Fecha</label>
			<input type="date"
				name="fecha_reserva"
				id="fecha_reserva"
				class="form-control"
				value="{{ old('fecha_reserva', $fecha ?? '') }}"
				required>
		</div>

		{{-- Hidden para torneos --}}
		<input type="hidden" name="torneo_id"                 value="{{ old('torneo_id', $torneo_id ?? '') }}">
		<input type="hidden" name="partido_id"                value="{{ old('partido_id', $partido_id ?? '') }}">
		<input type="hidden" name="participante_local_id"     value="{{ old('participante_local_id', $participante_local_id ?? '') }}">
		<input type="hidden" name="participante_visitante_id" value="{{ old('participante_visitante_id', $participante_visitante_id ?? '') }}">

		<button type="submit" class="btn btn-primary">Buscar</button>
		</form>
	</div>

	{{-- Fecha formateada --}}

    {{-- RESULTADOS: solo si ya hemos buscado --}}
    @if (isset($disponibilidades) and $errors->isEmpty())
		<div class="resultados-busqueda-reservas mt-5">
			<h4 class="mb-4-5 d-flex flex-wrap gap-3"><span>Resultados para el día</span> <span class="badge text-bg-success">{{ $fecha_formato_esp }}</span></h4>

			<div class="container-fluid p-0">
				@if (!$hayReservasDisponibles)
					<h5 class="mb-3">No hay reservas disponibles para este día</h5>
				@else
					<div class="accordion accordion-flush" id="accordionReservas">
					@php
						$contador = 0;
						$contadorCollapse = 0;
					@endphp

					@foreach ($disponibilidades as $disponibilidad)
						<div class="accordion-item caja-contenido mb-3 mb-sm-4">
							<div class="accordion-header">
								<button class="accordion-button p-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapse{{ $contadorCollapse }}" aria-expanded="true" aria-controls="collapseOne">
									<h5 class="mb-0">{{ $disponibilidad['pista']->nombre }} ({{ $disponibilidad['pista']->tipo }}) - Coste: {{ $disponibilidad['pista']->coste }} €</h5>
									@if(count($disponibilidad['horarios']) > 0)
										<span class="badge text-bg-success ms-2 me-3">{{ count($disponibilidad['horarios']) }}</span>
									@else
										<span class="badge text-bg-secondary ms-2 me-3">0</span>
									@endif
								</button>
							</div>
							<div id="collapse{{ $contadorCollapse }}" class="accordion-collapse collapse @php if (count($disponibilidad['horarios']) > 0) echo 'show'; @endphp">
								<div class="row row-cols-auto accordion-body p-3 pt-0 g-2">
									@forelse ($disponibilidad['horarios'] as $horario)
										@if (!$horario['reservada'])
											<form class="col" id="confirm-form-{{ $contador }}" action="{{ route('reservas.store') }}" method="POST" style="display:inline;">
												@csrf
												<input type="hidden" name="pista_id" value="{{ $disponibilidad['pista']->id }}">
												<input type="hidden" name="hora_inicio" value="{{ $horario['hora_inicio'] }}">
												<input type="hidden" name="hora_fin" value="{{ $horario['hora_fin'] }}">
												<input type="hidden" name="fecha_reserva" value="{{ $fecha }}">
												<input type="hidden" name="torneo_id" value="{{ old('torneo_id', $torneo_id ?? '') }}">
												<input type="hidden" name="partido_id" value="{{ old('partido_id', $partido_id ?? '') }}">
												<input type="hidden" name="participante_local_id" value="{{ old('participante_local_id', $participante_local_id ?? '') }}">
												<input type="hidden" name="participante_visitante_id" value="{{ old('participante_visitante_id', $participante_visitante_id ?? '') }}">
												<button type="submit" class="btn btn-primary" onclick='confirmarReserva(event, {{$contador}});'>{{ $horario['hora_inicio'] }} - {{ $horario['hora_fin'] }}</button>
											</form>
											@php
												$contador++;
											@endphp
										@else
											<div class="col">
												<button type="button" class="btn btn-primary" disabled>{{ $horario['hora_inicio'] }} - {{ $horario['hora_fin'] }}</button>
											</div>
										@endif
									@empty
										<p class="mb-0">No hay horarios disponibles para esta pista</p>
									@endforelse
								</div>
							</div>
						</div>
						@php
							$contadorCollapse++;
						@endphp
					@endforeach
					</div>
				@endif
			</div>
		</div>
    @endif

</div>
@endsection
