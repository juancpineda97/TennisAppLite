@extends('layouts.aplicacion')

@section('titulo', 'Torneos')

@section('acciones')
	<a href="{{ route('torneos.create') }}" class="btn btn-primary w-100">Crear Torneo</a>
@endsection

@if (session('success'))
	@push('scripts-especificos')
		<script src="{{ asset('assets/js/notificaciones/notificacionAccion.js') }}"></script>
		<script>
			notificacionAccion('success', '{{ session('success') }}');
		</script>
	@endpush
@endif

@section('content')
<div class="torneos">
    <div class="row g-4">
        @forelse($torneos as $torneo)
            <div class="col-12 col-md-6 col-xl-4">
                <div class="card caja-carta h-100">
                    <div class="card-header py-2-5">
                        <h6 class="mb-0 d-flex flex-nowrap gap-2">
                            <span>Torneo</span>
                            <span class="badge text-bg-success">{{ $torneo->id }}</span>
                        </h6>
                    </div>
                    <div class="card-body d-flex flex-column gap-0">
                        <p class="mb-1"><strong>Nombre:</strong> {{ $torneo->nombre }}</p>
                        <p class="mb-1"><strong>Creado por:</strong> {{ $torneo->creador->name }}</p>
                        <p class="mb-1"><strong>Fecha creación:</strong> {{ $torneo->created_at->format('d/m/Y') }}</p>
						<p class="mb-1"><strong>Número de participantes:</strong> {{ count($torneo->jugadores_torneo) }}</p>

						@if($torneo->hayGanador())
							<p class="mb-1"><strong>Estado: </strong><span class="badge bg-success">Finalizado</span></p>
							<p class="mb-2"><strong>Ganador: </strong>{{ $torneo->hayGanador() }}</p>
						@else
							<p class="mb-1"><strong>Estado: </strong><span class="badge bg-danger">En curso</span></p>
						@endif

                        <div class="d-flex flex-grow-1 flex-nowrap flex-column justify-content-end gap-2 mt-2">
                            <a href="{{ route('torneos.show', $torneo) }}" class="btn btn-primary btn-sm">Ver</a>

                            <form action="{{ route('torneos.destroy', $torneo) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="btn btn-outline-danger btn-sm w-100"
                                        onclick="return confirm('¿Eliminar este torneo?');">
                                    Eliminar
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 text-center">
                <div class="alert alert-info">No hay torneos creados todavía.</div>
            </div>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $torneos->links() }}
    </div>
</div>
@endsection
