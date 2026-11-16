@extends('layouts.aplicacion')

@section('titulo', 'Inicio')

@push('css-especificos')
	@vite('resources/css/inicio.css')
@endpush

@section('content')
<div class="container-fluid p-0">
	<div class="row g-4">
		<div class="col-12">
			<div class="caja-contenido p-4">
				@auth
					<h2 class="mb-3">Bienvenido, {{ Auth::user()->name }}</h2>
					<p class="texto-inicio-noticias mb-4">Aquí tienes las últimas noticias del club</p>
				@else
					<h2 class="mb-3">Regístrate o inicia sesión para ver más contenido</h2>
					<div class="d-flex gap-2">
						<a href="{{ route('register') }}" class="btn btn-primary">Registrarse</a>
						<a href="{{ route('login') }}" class="btn btn-outline-primary">Iniciar Sesión</a>
					</div>
				@endauth

				@if(count($noticias) > 0)
					<div id="carouselNoticias" class="carousel slide mt-4">
						<div class="carousel-indicators mb-0">
							@foreach($noticias as $key => $noticia)
								<button type="button" data-bs-target="#carouselNoticias" data-bs-slide-to="{{ $key }}" class="{{ $loop->first ? 'active' : '' }}" aria-current="true" aria-label="Slide {{ $key + 1 }}"></button>
							@endforeach
						</div>
						<div class="carousel-inner">
							@foreach($noticias as $noticia)
								<div class="carousel-item {{ $loop->first ? 'active' : '' }}" data-bs-interval="4000">
									<img src="{{ asset($noticia->foto ?? 'images/defaults/default-news-2.webp') }}" class="d-block w-100" style="max-height: 600px; object-fit: cover;" alt="{{ $noticia->titulo }}">
									<div class="carousel-caption w-100 start-0 bottom-0 pb-5">
										<h3 class="mb-3" style="color: white">{{ $noticia->titulo }}</h3>
										<a href="{{ route('noticias.show', $noticia->id) }}" class="btn btn-primary">Ver más</a>
									</div>
								</div>
							@endforeach
						</div>
						<button class="carousel-control-prev" type="button" data-bs-target="#carouselNoticias" data-bs-slide="prev">
							<span class="carousel-control-prev-icon" aria-hidden="true"></span>
							<span class="visually-hidden">Anterior</span>
						</button>
						<button class="carousel-control-next" type="button" data-bs-target="#carouselNoticias" data-bs-slide="next">
							<span class="carousel-control-next-icon" aria-hidden="true"></span>
							<span class="visually-hidden">Siguiente</span>
						</button>
					</div>
				@endif

				@auth
					<div class="row g-4 mt-4">
						<div class="col-12">
							<div class="card caja-carta h-100">
								<div class="card-header p-3">
									<h5 class="mb-0">Tus Reservas para Hoy</h5>
								</div>
								<div class="card-body">
									@forelse($reservasHoy as $reserva)
										<div class="d-flex justify-content-between align-items-center border-bottom py-2">
											<div>
												<strong>{{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</strong><br>
												<small class="text-muted">{{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') }} en {{ $reserva->pista->nombre ?? 'Pista Eliminada' }}</small>
											</div>
											<a href="{{ route('reservas.show', $reserva->id) }}" class="btn btn-outline-primary btn-sm">Ver</a>
										</div>
									@empty
										<p class="text-muted">No tienes reservas para hoy</p>
									@endforelse
									<a href="{{ route('reservas.index') }}" class="btn btn-primary w-100 mt-3">Ver todas tus reservas</a>
								</div>
							</div>
						</div>

						<div class="col-12 col-lg-6">
							<div class="card caja-carta h-100">
								<div class="card-header p-3">
									<h5 class="mb-0">Últimas 5 Reservas Jugadas</h5>
								</div>
								<div class="card-body">
									@forelse($reservasJugadas as $reserva)
										<div class="d-flex justify-content-between align-items-center border-bottom py-2">
											<div>
												<strong>{{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</strong><br>
												<small class="text-muted">{{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') }} en {{ $reserva->pista->nombre ?? 'Pista Eliminada' }}</small>
											</div>
											<a href="{{ route('reservas.show', $reserva->id) }}" class="btn btn-outline-primary btn-sm">Ver</a>
										</div>
									@empty
										<p class="text-muted">No tienes reservas jugadas</p>
									@endforelse
									<a href="{{ route('reservas.index') }}" class="btn btn-primary w-100 mt-3">Ver todas tus reservas</a>
								</div>
							</div>
						</div>

						<div class="col-12 col-lg-6">
							<div class="card caja-carta h-100">
								<div class="card-header p-3">
									<h5 class="mb-0">Próximas 5 Reservas</h5>
								</div>
								<div class="card-body">
									@forelse($proximasReservas as $reserva)
										<div class="d-flex justify-content-between align-items-center border-bottom py-2">
											<div>
												<strong>{{ \Carbon\Carbon::parse($reserva->fecha_reserva)->format('d/m/Y') }}</strong><br>
												<small class="text-muted">{{ \Carbon\Carbon::parse($reserva->hora_inicio)->format('H:i') }} - {{ \Carbon\Carbon::parse($reserva->hora_fin)->format('H:i') }} en {{ $reserva->pista->nombre ?? 'Pista Eliminada' }}</small>
											</div>
											<a href="{{ route('reservas.show', $reserva->id) }}" class="btn btn-outline-primary btn-sm">Ver</a>
										</div>
									@empty
										<p class="text-muted">No tienes reservas próximas</p>
									@endforelse
									<a href="{{ route('reservas.index') }}" class="btn btn-primary w-100 mt-3">Ver todas tus reservas</a>
								</div>
							</div>
						</div>
					</div>

					<div class="row g-4 mt-4">
						<div class="col-12 col-xl-6">
							<div class="card caja-carta h-100">
								<div class="card-header p-3">
									<h5 class="mb-0">Ranking de Más Partidos Ganados</h5>
								</div>
								<div class="card-body">
									@foreach($rankingMasPartidosGanados as $item)
										<div class="d-flex justify-content-between align-items-center border-bottom py-2">
											<div>
												@if ($loop->iteration === 1) 🥇
												@elseif ($loop->iteration === 2) 🥈
												@elseif ($loop->iteration === 3) 🥉
												@endif
												<strong>{{ $item['usuario']->name }}</strong><br>
												<small class="text-muted">Forma: {{ implode(" - ", $item['forma']) }}</small>
											</div>
											<span class="badge bg-success">{{ $item['partidos_ganados'] }} ganados</span>
										</div>
									@endforeach
								</div>
							</div>
						</div>

						<div class="col-12 col-xl-6">
							<div class="card caja-carta h-100">
								<div class="card-header p-3">
									<h5 class="mb-0">Ranking de Mayor Porcentaje de Victorias</h5>
								</div>
								<div class="card-body">
									@foreach($rankingMayorPorcentajeVictorias as $item)
										<div class="d-flex justify-content-between align-items-center border-bottom py-2">
											<div>
												@if ($loop->iteration === 1) 🥇
												@elseif ($loop->iteration === 2) 🥈
												@elseif ($loop->iteration === 3) 🥉
												@endif
												<strong>{{ $item['usuario']->name }}</strong><br>
												<small class="text-muted">Forma: {{ implode(" - ", $item['forma']) }}</small>
											</div>
											<span class="badge bg-warning text-dark">{{ number_format($item['porcentaje_victorias'], 2) }}%</span>
										</div>
									@endforeach
								</div>
							</div>
						</div>
					</div>
				@endauth
			</div>
		</div>
	</div>
</div>
@endsection
