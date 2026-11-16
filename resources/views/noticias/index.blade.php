@extends('layouts.aplicacion')

@section('titulo', 'Noticias')

@if (session('success'))
	@push('scripts-especificos')
		<script src="{{ asset('assets/js/notificaciones/notificacionAccion.js') }}"></script>
		<script>
			notificacionAccion('success', '{{ session('success') }}');
		</script>
	@endpush
@endif

@push('css-especificos')
	@vite('resources/css/noticias.css')
@endpush

@section('content')
<div class="noticias">

	@can('create', App\Models\Noticia::class)
		<a href="{{ route('noticias.create') }}" class="d-block btn-fixed-mobile">
			<x-aniadir />
		</a>
    @endcan

	<div class="container-fluid p-0">
		<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 mt-2 g-4">
			@if(isset($noticias) && count($noticias) > 0)
				@foreach($noticias as $noticia)
					<div class="col">
						<div class="card caja-contenido noticia h-100">
							@if(isset($noticia->foto) && $noticia['foto'] != null)
								<img src="{{ $noticia->foto }}" class="card-img-top" alt="{{ $noticia->titulo }}">
							@endif
							<div class="card-body d-flex flex-column g-3 justify-content-between">
								<div class="texto-noticia">
									<h5 class="card-title">{{ $noticia->titulo}}</h5>
									<p class="card-text">{{ Str::limit($noticia->texto, 100) }}</p>
								</div>
								<a href="{{ route('noticias.show', $noticia->id) }}" class="btn btn-primary">Ver más</a>
							</div>
						</div>
					</div>
				@endforeach
			@else
				<h5>No hay noticias disponibles</h5>
			@endif
		</div>
	</div>
	
	<div class="container-fluid p-0 my-3">
		{{ $noticias->links() }}
	</div>
</div>
@endsection