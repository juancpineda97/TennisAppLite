@extends('layouts.aplicacion')

@section('titulo', 'Pistas')

@can('create', App\Models\Pista::class)
	@section('acciones')
		<a href="{{ route('pistas.create') }}" class="btn btn-primary w-100">Añadir Pista</a>
	@endsection
@endcan

@if (session('success'))
	@push('scripts-especificos')
		<script src="{{ asset('assets/js/notificaciones/notificacionAccion.js') }}"></script>
		<script>
			notificacionAccion('success', '{{ session('success') }}');
		</script>
	@endpush
@endif

@section('content')
<div class="pistas">
	<div class="row g-4">
		@forelse($pistas as $pista)
			<div class="col-12 col-md-6 col-xl-4">
				{{-- Tarjeta de pista --}}
				<div class="card caja-carta h-100">
					<div class="card-header py-2-5">
						<h6 class="mb-0 d-flex flex-nowrap gap-2"><span>{{ $pista->nombre }}</span></h6>
					</div>
					<div class="card-body d-flex flex-column gap-0">

						<p class="mb-1"><strong>Tipo:</strong> {{ $pista->tipo }}</p>
						<p class="mb-1">
							<strong>Estado:</strong>
							@if($pista->estaAbierta())
								<span class="badge bg-success">Abierta</span>
							@else
								<span class="badge bg-danger">Cerrada</span>
							@endif
						</p>
						<p class="mb-1"><strong>Duración:</strong> {{ $pista->duracion_reserva }} min</p>
						<p class="mb-2"><strong>Coste:</strong> {{ $pista->coste }}€</p>

						<div class="d-flex flex-grow-1 flex-nowrap flex-column justify-content-end gap-2 mt-2">
							<a href="{{ route('pistas.show', $pista) }}" class="btn btn-primary btn-sm">Ver Detalles</a>
						</div>
					</div>
				</div>
			</div>
		@empty
			<div class="col-12 text-center">
				<div class="alert alert-info">No hay pistas disponibles</div>
			</div>
		@endforelse
	</div>

	{{ $pistas->links() }}
</div>
@endsection
