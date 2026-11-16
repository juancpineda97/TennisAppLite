<div>
	{{-- Mensaje de error --}}
	@if($errorMessage)
		<div class="alert alert-danger mt-3">
			<p class="mb-0">{{ $errorMessage }}</p>
		</div>
	@endif

	{{-- Campo de búsqueda --}}
	<div class="mb-3">
		<input type="text" wire:model.live="search" placeholder="Buscar usuario..." class="form-control" />
	</div>

	{{-- Resultados de búsqueda --}}
	@if(!empty($players))
		<ul class="list-group mb-4">
			@foreach($players as $player)
				<li class="list-group-item d-flex justify-content-between align-items-center" wire:click="addPlayer({{ $player->id }})" style="cursor: pointer;">
					<span>{{ $player->name }} <small class="text-muted">({{ $player->email }})</small></span>
					<span class="badge bg-primary">Añadir</span>
				</li>
			@endforeach
		</ul>
	@endif

	{{-- Jugadores seleccionados --}}
	<h5 class="mb-3">Jugadores Seleccionados</h5>

	@if(!empty($selectedPlayers))
		<div class="d-flex flex-wrap gap-2">
			@foreach($selectedPlayers as $index => $player)
				<div class="border rounded-pill px-3 py-2 d-flex align-items-center gap-2 bg-light">
					<input type="hidden" name="jugadores_torneo[]" value="{{ $player['id'] }}">
					<strong class="mb-0">{{ $player['name'] }}</strong>
					<button type="button" class="btn btn-sm btn-danger" wire:click="removePlayer({{ $index }})" title="Eliminar jugador">
						Eliminar
					</button>
				</div>
			@endforeach
		</div>
	@else
		<p class="text-muted">No hay jugadores seleccionados.</p>
	@endif
</div>
