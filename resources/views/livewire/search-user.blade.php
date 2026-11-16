<div class="container-fluid w-100 p-0 mt-4">
	@if($errorMessage)
		<div class="alert alert-danger mb-5 mt-0 pt-2 pb-0">
			<p class="mb-2">{{ $errorMessage }}</p>
		</div>
	@endif

	<div class="row g-4">
		<div class="col-12 col-md-6 m-0 h-100">
			<form id="confirm-tipo-partido-form" action="{{ route('reservas.setTipoPartido', $reserva) }}" method="POST">
				@csrf
				<div class="card caja-carta h-100">
					<div class="card-header py-2-5">
						<label for="tipo_partido" class="form-label h5 mb-0">Seleccionar Tipo de Partido</label>
					</div>

					<div class="card-body p-4">
						<div class="input-group">
							<select name="tipo_partido" id="tipo_partido" class="form-select">
								<option value="individual" {{ $reserva->tipo_partido === 'individual' ? 'selected' : '' }}>Individual</option>
								<option value="dobles" {{ $reserva->tipo_partido === 'dobles' ? 'selected' : '' }}>Dobles</option>
							</select>
							<button type="submit" class="btn btn-primary" onclick='confirmarCambioTipoPartido(event);'>Guardar</button>
						</div>
					</div>
				</div>
			</form>
		</div>

		<div class="col-12 col-md-6 mt-4 mt-md-0 m-0 h-100">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Añadir Jugadores a la Reserva</h5>
				</div>
				<div class="card-body p-4">
					<input type="text" wire:model.live="search" placeholder="Buscar usuario..." class="form-control">

					@if(!empty($players))
						<ul class="list-group mt-2">
							@foreach($players as $player)
								<li class="list-group-item" wire:click="addPlayer({{ $player->id }})">
									{{ $player->name }} - {{ $player->email }}
								</li>
							@endforeach
						</ul>
					@endif

					<button wire:click="addPlayer" class="btn btn-primary mt-3">Añadir Jugador No Registrado</button>
				</div>
			</div>
		</div>
	</div>

	<div class="row g-4 m-0 p-0">
		<div class="col-12 mt-4 p-0">
			<div class="card caja-carta h-100">
				<div class="card-header py-2-5">
					<h5 class="mb-0">Jugadores Seleccionados</h5>
				</div>
				<div class="card-body p-4">
					@if(!empty($selectedPlayers))
						<div class="d-flex flex-wrap gap-4 my-3">
							@foreach($selectedPlayers as $index => $player)
								<div class="input-group flex-nowrap mb-2 w-auto">
									<span class="input-group-text">{{ $player['name'] }}</span>

									<select class="form-select w-auto" style="min-width: 150px"
										wire:model="selectedPlayers.{{ $index }}.role"
										wire:change="updatePlayerRole({{ $index }}, $event.target.value)">
										<option value="">Rol</option>
										<option value="local">Local</option>
										<option value="visitante">Visitante</option>
									</select>

									<button class="btn btn-danger" type="button" wire:click="removePlayer({{ $index }})">
										Eliminar
									</button>
								</div>
							@endforeach
						</div>
					@else
						<p>No hay jugadores seleccionados.</p>
					@endif

					<button wire:click="savePlayers" class="btn btn-primary mt-2">Guardar Jugadores</button>
				</div>
			</div>
		</div>
	</div>
</div>