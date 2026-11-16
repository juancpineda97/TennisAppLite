<nav class="menu-navegacion-movil d-block d-md-none">

	<div id="menu-blur-movil" onclick="cerrarMenu()"></div>

	<!-- Menú de Navegación -->
	<div id="menu-content-movil" class="d-flex flex-column gap-1 p-3">

		<a href="{{ route('index') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('index') ? 'active' : '' }}">
			<x-icono-dashboard />
			<h5 class="m-0 text-nowrap">Inicio</h5>
		</a>

		<a href="{{ route('noticias.index') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('noticias.*') ? 'active' : '' }}">
			<x-icono-noticias />
			<h5 class="m-0 text-nowrap">Noticias</h5>
		</a>

		@can('viewAny', App\Models\Pista::class)
			<a href="{{ route('pistas.index') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('pistas.*') ? 'active' : '' }}">
				<x-icono-raqueta />
				<h5 class="m-0 text-nowrap">Pistas</h5>
			</a>
		@endcan

		@if (Auth::check())
			<a href="{{ route('reservas.index') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('reservas.*') ? 'active' : '' }}">
				<x-icono-ticket />
				<h5 class="m-0 text-nowrap">Mis Reservas</h5>
			</a>

			<a href="{{ route('ranking.index') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('ranking.*') ? 'active' : '' }}">
				<x-icono-ranking />
				<h5 class="m-0 text-nowrap">Rankings</h5>
			</a>

			<a href="{{ route('torneos.index') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('torneos.*') ? 'active' : '' }}">
				<x-icono-trofeo />
				<h5 class="m-0 text-nowrap">Torneos</h5>
			</a>

			<a href="{{ route('profile.edit') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('profile.*') ? 'active' : '' }}">
				<x-icono-perfil />
				<h5 class="m-0 text-nowrap">{{ Auth::user()->name ?? '' }}</h5>
			</a>

			<a href="{{ route('logout') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('logout') ? 'active' : '' }}"
			onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
				<x-icono-off />
				<h5 class="m-0 text-nowrap">Cerrar sesión</h5>
			</a>

			<form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
				@csrf
			</form>
		@else
			<a href="{{ route('login') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('login') ? 'active' : '' }}">
				<x-icono-login />
				<h5 class="m-0 text-nowrap">Iniciar sesión</h5>
			</a>

			<a href="{{ route('register') }}" class="d-flex text-decoration-none gap-2 align-items-center p-3 {{ request()->routeIs('register') ? 'active' : '' }}">
				<x-icono-registrar />
				<h5 class="m-0 text-nowrap">Registrarse</h5>
			</a>
		@endif

		<div id="menu-footer-movil-acciones" class="flex-grow-1 d-flex flex-column flex-nowrap align-items-center justify-content-end gap-2-5">
			@yield('acciones')
		</div>

	</div>
</nav>
