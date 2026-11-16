@extends('layouts.aplicacion')

@section('titulo', 'Ranking')

@section('content')
<div class="container-fluid p-0">
	<div class="row g-4">
		<div class="col-12">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">{{ $titulo }}</h5>
				</div>
				<div class="card-body">
					@foreach($items as $index => $item)
						<div class="d-flex justify-content-between align-items-center border-bottom py-2">
							<div>
								@if ($loop->iteration === 1)
									🥇
								@elseif ($loop->iteration === 2)
									🥈
								@elseif ($loop->iteration === 3)
									🥉
								@endif
								<strong>{{ $item['usuario']->name }}</strong><br>
								@if(isset($item['forma']))
									<small class="text-muted">Forma: {{ implode(' - ', $item['forma']) }}</small>
								@endif
							</div>
							<span class="badge bg-secondary">
								@if(isset($item['partidos_ganados']))
									{{ $item['partidos_ganados'] }} ganados
								@elseif(isset($item['sets_ganados']))
									{{ $item['sets_ganados'] }} sets
								@elseif(isset($item['porcentaje_victorias']))
									{{ number_format($item['porcentaje_victorias'], 2) }}% victorias
								@elseif(isset($item['partidos_jugados']))
									{{ $item['partidos_jugados'] }} partidos
								@endif
							</span>
						</div>
					@endforeach
					<div class="mt-3">
						{{ $items->links() }}
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
@endsection
