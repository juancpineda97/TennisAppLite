@extends('layouts.aplicacion')

@section('titulo', 'Rankings')

@section('content')
<div class="container-fluid p-0">
    <div class="row g-4">
        {{-- Más partidos ganados --}}
        <div class="col-12 col-md-6">
            <div class="card caja-carta h-100">
                <div class="card-header py-2-5">
                    <h5 class="mb-0">Usuarios con más partidos ganados</h5>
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
                    <a href="{{ route('ranking.partidosGanados') }}" class="btn btn-primary w-100 mt-3">Ver ranking completo</a>
                </div>
            </div>
        </div>

        {{-- Más sets ganados --}}
        <div class="col-12 col-md-6">
            <div class="card caja-carta h-100">
                <div class="card-header py-2-5">
                    <h5 class="mb-0">Usuarios con más sets ganados</h5>
                </div>
                <div class="card-body">
                    @foreach($rankingMasSetsGanados as $item)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
								@if ($loop->iteration === 1) 🥇
								@elseif ($loop->iteration === 2) 🥈
								@elseif ($loop->iteration === 3) 🥉
								@endif
                                <strong>{{ $item['usuario']->name }}</strong><br>
                                <small class="text-muted">Forma: {{ implode(" - ", $item['forma']) }}</small>
                            </div>
                            <span class="badge bg-info">{{ $item['sets_ganados'] }} sets</span>
                        </div>
                    @endforeach
                    <a href="{{ route('ranking.setsGanados') }}" class="btn btn-primary w-100 mt-3">Ver ranking completo</a>
                </div>
            </div>
        </div>

        {{-- Mayor porcentaje de victorias --}}
        <div class="col-12 col-md-6">
            <div class="card caja-carta h-100">
                <div class="card-header py-2-5">
                    <h5 class="mb-0">Mayor porcentaje de victorias</h5>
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
                    <a href="{{ route('ranking.porcentajeVictorias') }}" class="btn btn-primary w-100 mt-3">Ver ranking completo</a>
                </div>
            </div>
        </div>

        {{-- Más partidos jugados --}}
        <div class="col-12 col-md-6">
            <div class="card caja-carta h-100">
                <div class="card-header py-2-5">
                    <h5 class="mb-0">Usuarios con más partidos jugados</h5>
                </div>
                <div class="card-body">
                    @foreach($rankingMasPartidosJugados as $item)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
								@if ($loop->iteration === 1) 🥇
								@elseif ($loop->iteration === 2) 🥈
								@elseif ($loop->iteration === 3) 🥉
								@endif
                                <strong>{{ $item['usuario']->name }}</strong><br>
                                <small class="text-muted">Forma: {{ implode(" - ", $item['forma']) }}</small>
                            </div>
                            <span class="badge bg-secondary">{{ $item['partidos_jugados'] }} partidos</span>
                        </div>
                    @endforeach
                    <a href="{{ route('ranking.partidosJugados') }}" class="btn btn-primary w-100 mt-3">Ver ranking completo</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
