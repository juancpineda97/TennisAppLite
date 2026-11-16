@extends('layouts.aplicacion')

@section('titulo', 'Editar Noticia')

@push('scripts-especificos')
	@vite('resources/js/eliminar-foto-formulario.js')
@endpush

@section('content')
<div class="editar-noticia">
	<div class="container-fluid">
		<div class="row justify-content-center">
			<div class="col-12 col-lg-9">
				<form action="{{ route('noticias.update', $noticia->id) }}" method="POST" enctype="multipart/form-data">
					@csrf
					@method('PUT')
					<div class="form-group mb-3">
						<label for="titulo" class="form-label">Título</label>
						<input type="text" name="titulo" id="titulo" class="form-control" value="{{ old('titulo', $noticia->titulo) }}" required>
					</div>
					<div class="form-group mb-3">
						<label for="texto" class="form-label">Texto</label>
						<textarea name="texto" id="texto" class="form-control" rows="5" required>{{ old('texto', $noticia->texto) }}</textarea>
					</div>

					<div class="form-group mb-3">
						<label for="foto" class="form-label">Foto</label>
						<div class="input-group">
							<input type="file" name="foto" id="foto" class="form-control" value="{{ old('foto', $noticia->foto) }}">
							<button class="btn btn-secondary" type="button" id="boton-eliminar">Eliminar</button>
						</div>
					</div>
					<button type="submit" class="btn btn-primary mt-3">Actualizar</button>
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
