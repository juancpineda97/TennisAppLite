<header class="container-fluid p-4 py-md-4-5">
	<div class="row align-items-center justify-content-between g-0">

		{{-- IZQUIERDA --}}
		<div class="col-10 col-md-8 text-start d-block">
			{{-- Título visible en escritorio --}}
			<h1 class="h3 m-0 titulo-pagina text-nowrap">@yield('titulo')</h1>
		</div>

		{{-- DERECHA --}}
		<div class="col-2 col-md-4 text-end d-flex justify-content-end align-items-center gap-0">
			{{-- Escritorio: nombre + icono --}}
			<h5 class="d-none d-md-inline-block me-3 mb-0 text-nowrap nombre-usuario-header">{{ Auth::user()->name ?? '' }}</h5>

			<a id="boton-perfil" class="d-none d-md-block" href="{{ route('profile.edit') }}">
				<x-perfil />
			</a>
			
			<div id="menu-toggle-movil" class="d-md-none d-block">
				<x-hamburguesa />
				<x-hamburguesa-abierta />
			</div>
		</div>

	</div>
</header>
