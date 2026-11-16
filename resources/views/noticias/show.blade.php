@extends('layouts.aplicacion')

@section('titulo', 'Noticia')

@push('scripts-especificos')
	<script src="{{ asset('assets/js/alertas/eliminarElemento.js') }}"></script>
@endpush

@push('css-especificos')
	@vite('resources/css/noticia.css')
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
<div class="noticia">
    <h1 class="mb-4">{{ $noticia->titulo }}</h1>
	<div class="contenido-noticia">
		<div class="row">
			<div class="col-12 col-lg-6 mb-lg-0 mb-4">
				@if(isset($noticia['foto']) && $noticia['foto'] != null)
					<img src="{{ asset($noticia['foto']) }}" class="imagen-noticia img-fluid position-sticky" alt="{{ $noticia['titulo'] }}">
				@endif
			</div>
			<div class="col-12 col-lg-6">
    			<p>{{ $noticia['texto'] }}</p>
			</div>
		</div>
	</div>

	<div class="botones-acciones-noticia mt-4">
		<div class="row justify-content-center">
			<div class="col-auto">
				@can('update', $noticia)
					<a href="{{ route('noticias.edit', $noticia['id']) }}" class="btn btn-secondary">Editar</a>
				@endcan

				@can('delete', $noticia)
					<form id="delete-form" action="{{ route('noticias.destroy', $noticia['id']) }}" method="POST" class="d-inline">
						@csrf
						@method('DELETE')
						<button type="submit" id="delete-button" class="btn btn-danger" onclick='eliminarElemento("Eliminar noticia", "¿Desea eliminar la noticia?", event);'>Eliminar</button>
					</form>
				@endcan
			</div>
		</div>
	</div>
</div>
@endsection
