@extends('layouts.aplicacion')

@section('titulo', 'Crear Noticia')

@push('scripts-especificos')
	@vite('resources/js/eliminar-foto-formulario.js')
@endpush

@section('content')
<div class="aniadir-noticia">
	<div class="container-fluid">
		<div class="row justify-content-center">
			<div class="col-12 col-lg-9">
				<form action="{{ route('noticias.store') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="form-group mb-3">
						<label class="form-label" for="titulo">Título</label>
						<input type="text" class="form-control" id="titulo" name="titulo" required>
					</div>
					<div class="form-group mb-3">
						<label class="form-label" for="texto">Texto</label>
						<textarea class="form-control" id="texto" name="texto" rows="5" required></textarea>
					</div>
					<div class="form-group mb-3">
						<label for="foto" class="form-label">Foto</label>
						<div class="input-group">
							<input type="file" class="form-control" id="foto" name="foto">
							<button class="btn btn-secondary" type="button" id="boton-eliminar">Eliminar</button>
						</div>
					</div>
					<button type="submit" class="btn btn-primary mt-3">Guardar</button>
					<a href="{{ route('noticias.index') }}" class="btn btn-secondary mt-3">Cancelar</a>

					<!-- Mostrar errores de validación -->
					@if ($errors->any())
						<div class="alert alert-danger mt-3 pt-2 pb-0">
							@foreach ($errors->all() as $error)
								<p class="mb-2">{{ $error }}</p>
							@endforeach
						</div>
					@endif
				</form>
			</div>
		</div>
	</div>
</div>
@endsection