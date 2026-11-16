@extends('layouts.aplicacion')

@section('titulo', 'Crear Torneo')

@push('scripts-especificos')
	<script src="{{ asset('assets/js/validacion/validacionTorneo.js') }}"></script>
@endpush

@section('content')
<div class="container-fluid p-0">
	<div class="row g-4">
		<div class="col-12">
			<div class="caja-contenido p-4">

				<div id="error-jugadores-torneo" class="alert alert-danger mt-2" style="display:none;"></div>

				@if ($errors->any())
					<div class="alert alert-danger">
						<ul class="mb-0">
							@foreach ($errors->all() as $error)
								<li>{{ $error }}</li>
							@endforeach
						</ul>
					</div>
				@endif

				<form id="create-torneo-form" action="{{ route('torneos.store') }}" method="POST">
					@csrf

					{{-- Nombre del torneo --}}
					<div class="mb-3">
						<label for="nombre" class="form-label h5">Nombre del Torneo</label>
						<input
							type="text"
							name="nombre"
							id="nombre"
							class="form-control @error('nombre') is-invalid @enderror"
							value="{{ old('nombre') }}"
							required
						>
						@error('nombre')
							<div class="invalid-feedback">{{ $message }}</div>
						@enderror
					</div>

					{{-- Jugadores --}}
					<div class="mb-3">
						<label class="form-label h5">Seleccionar Jugadores</label>
						<p class="text-muted">Debes elegir al menos 2 jugadores (formato individual).</p>

						@livewire('select-players')

						@error('jugadores')
							<div class="text-danger mt-2">{{ $message }}</div>
						@enderror
					</div>

					<div class="d-flex gap-2 mt-4">
						<button type="submit" class="btn btn-primary">Crear Torneo</button>
						<a href="{{ route('torneos.index') }}" class="btn btn-outline-primary">Cancelar</a>
					</div>
				</form>

			</div>
		</div>
	</div>
</div>
@endsection
