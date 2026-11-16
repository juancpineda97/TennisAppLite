<div>
    @if (session()->has('message'))
        <div class="alert alert-success">
            {{ session('message') }}
        </div>
    @endif

    @foreach ($sets as $index => $set)
		<div class="mb-4">
			<label class="form-label h6">Set {{ $index + 1 }}</label>
			<div class="input-group mb-2 flex-nowrap">
				<span class="input-group-text">Local</span>
				<input type="number" wire:model="sets.{{ $index }}.resultado_local"
					class="form-control w-auto" placeholder="0" min="0">

				<span class="input-group-text">Visitante</span>
				<input type="number" wire:model="sets.{{ $index }}.resultado_visitante"
					class="form-control w-auto" placeholder="0" min="0">

				<button type="button" class="btn btn-danger" style="min-width: 100px;" wire:click="removeSet({{ $index }})">Eliminar</button>
			</div>
		</div>
	@endforeach

    <button type="button" wire:click="addSet" class="btn btn-secondary">Añadir Set</button>
    <button type="button" wire:click="saveSets" class="btn btn-primary">Guardar Sets</button>
</div>
