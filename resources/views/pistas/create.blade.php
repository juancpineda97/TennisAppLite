@extends('layouts.aplicacion')

@section('titulo', 'Crear Pista')

@can('create', App\Models\Pista::class)
	@section('acciones')
		<a href="{{ route('pistas.create') }}" class="btn btn-primary w-100">Añadir Pista</a>
	@endsection
@endcan

@section('content')
<div class="container-fluid p-0">
    <div class="row g-4">
        @include('partials.errors')
        <div class="col-12">
			<div class="caja-contenido p-4">
                <form action="{{ route('pistas.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label for="nombre" class="form-label h5">Nombre</label>
                        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="tipo" class="form-label h5">Tipo</label>
                        <input type="text" name="tipo" id="tipo" class="form-control" value="{{ old('tipo') }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="duracion_reserva" class="form-label h5">Duración (minutos) de cada reserva</label>
                        <input type="number" name="duracion_reserva" id="duracion_reserva" class="form-control" value="{{ old('duracion_reserva') }}" required>
                    </div>

                    <div class="mb-4">
                        <label for="coste" class="form-label h5">Coste</label>
                        <input type="number" step="0.01" name="coste" id="coste" class="form-control" value="{{ old('coste') }}" required>
                    </div>


                    <div class="mb-4">
                        <h5>Tramos de Horario</h5>
                        <div id="horarios-container">
                            {{-- Aquí se insertarán los bloques de horario --}}
                            @if(old('horarios'))
                                @foreach(old('horarios') as $i => $oldTramo)
                                    <div class="card mb-2 horario-item" data-index="{{ $i }}">
                                        <div class="card-body">
                                            <div class="row align-items-end gx-2">
                                                <div class="col-2">
                                                    <label class="form-label h6">Día</label>
                                                    <select name="horarios[{{ $i }}][dia_semana]" class="form-select" required>
                                                        @php
                                                            $dias = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
                                                        @endphp
                                                        @foreach($dias as $idx => $d)
                                                            <option value="{{ $idx }}"
                                                                @selected(isset($oldTramo['dia_semana']) && $oldTramo['dia_semana'] == $idx)
                                                            >{{ $d }}</option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label h6">Hora Apertura</label>
                                                    <input type="time"
                                                        name="horarios[{{ $i }}][hora_apertura]"
                                                        class="form-control"
                                                        value="{{ $oldTramo['hora_apertura'] ?? '' }}"
                                                        required>
                                                </div>
                                                <div class="col-3">
                                                    <label class="form-label h6">Hora Cierre</label>
                                                    <input type="time"
                                                        name="horarios[{{ $i }}][hora_cierre]"
                                                        class="form-control"
                                                        value="{{ $oldTramo['hora_cierre'] ?? '' }}"
                                                        required>
                                                </div>
                                                <div class="col-2">
                                                    <button type="button"
                                                            class="btn btn-danger remove-horario"
                                                            title="Eliminar tramo">
                                                        Eliminar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <button type="button" id="agregar-horario" class="btn btn-primary mt-2">
                            + Añadir Tramo
                        </button>
                    </div>

                    <div class="mb-4">
                        <h5>Cierres Puntuales <small class="text-muted">(opcional)</small></h5>
                        <div id="cierres-container">
                            {{-- Aquí se insertarán los bloque de cierres --}}
                            @if(old('cierres'))
                                @foreach(old('cierres') as $i => $oldCierre)
                                    <div class="card mb-2 cierre-item" data-index="{{ $i }}">
                                        <div class="card-body">
                                            <div class="row align-items-end gx-2">
                                                <div class="col-3">
                                                    <label class="form-label h6">Fecha Cierre</label>
                                                    <input type="date"
                                                        name="cierres[{{ $i }}][fecha_cierre]"
                                                        class="form-control"
                                                        value="{{ $oldCierre['fecha_cierre'] ?? '' }}"
                                                        required>
                                                </div>
                                                <div class="col-5">
                                                    <label class="form-label h6">Motivo</label>
                                                    <input type="text"
                                                        name="cierres[{{ $i }}][motivo]"
                                                        class="form-control"
                                                        value="{{ $oldCierre['motivo'] ?? '' }}">
                                                </div>
                                                <div class="col-2">
                                                    <button type="button"
                                                            class="btn btn-danger remove-cierre"
                                                            title="Eliminar cierre">
                                                        Eliminar
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>

                        <button type="button" id="agregar-cierre" class="btn btn-primary mt-2">
                            + Añadir Cierre
                        </button>
                    </div>

                    <button type="submit" class="btn btn-primary mt-4 me-2">Guardar Pista</button>
                    <a href="{{ route('pistas.index') }}" class="btn btn-secondary mt-4">Cancelar</a>
                </form>
            </div>
        </div>
    </div>
</div>

<template id="template-horario">
    <div class="card mb-2 horario-item" data-index="__INDEX__">
        <div class="card-body">
            <div class="row align-items-end gx-2">
                <div class="col-2">
                    <label class="form-label h6">Día</label>
                    <select name="horarios[__INDEX__][dia_semana]" class="form-select" required>
                        @php
                            $dias = ['Lunes','Martes','Miércoles','Jueves','Viernes','Sábado','Domingo'];
                        @endphp
                        @foreach($dias as $idx => $d)
                            <option value="{{ $idx }}">{{ $d }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-3">
                    <label class="form-label h6">Hora Apertura</label>
                    <input type="time"
                           name="horarios[__INDEX__][hora_apertura]"
                           class="form-control"
                           required>
                </div>
                <div class="col-3">
                    <label class="form-label h6">Hora Cierre</label>
                    <input type="time"
                           name="horarios[__INDEX__][hora_cierre]"
                           class="form-control"
                           required>
                </div>
                <div class="col-2">
                    <button type="button"
                            class="btn btn-danger remove-horario"
                            title="Eliminar tramo">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<template id="template-cierre">
    <div class="card mb-2 cierre-item" data-index="__INDEX__">
        <div class="card-body">
            <div class="row align-items-end gx-2">
                <div class="col-3">
                    <label class="form-label h6">Fecha Cierre</label>
                    <input type="date"
                           name="cierres[__INDEX__][fecha_cierre]"
                           class="form-control"
                           required>
                </div>
                <div class="col-5">
                    <label class="form-label h6">Motivo</label>
                    <input type="text"
                           name="cierres[__INDEX__][motivo]"
                           class="form-control">
                </div>
                <div class="col-2">
                    <button type="button"
                            class="btn btn-danger remove-cierre"
                            title="Eliminar cierre">
                        Eliminar
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

{{-- 7. Script para agregar/retirar dinámicamente --}}
@push('scripts-especificos')
<script>
document.addEventListener('DOMContentLoaded', () => {
    let idxHorario = {{ old('horarios') ? count(old('horarios')) : 0 }};
    let idxCierre  = {{ old('cierres') ? count(old('cierres')) : 0 }};

    // Función para insertar un nuevo tramo en el contenedor
    document.getElementById('agregar-horario').addEventListener('click', () => {
        const tpl   = document.getElementById('template-horario').innerHTML;
        const html  = tpl.replace(/__INDEX__/g, idxHorario);
        const div   = document.createElement('div');
        div.innerHTML = html;
        document.getElementById('horarios-container').appendChild(div.firstElementChild);
        idxHorario++;
    });

    // Función para insertar un nuevo cierre en el contenedor
    document.getElementById('agregar-cierre').addEventListener('click', () => {
        const tpl   = document.getElementById('template-cierre').innerHTML;
        const html  = tpl.replace(/__INDEX__/g, idxCierre);
        const div   = document.createElement('div');
        div.innerHTML = html;
        document.getElementById('cierres-container').appendChild(div.firstElementChild);
        idxCierre++;
    });

    // Delegación de evento para eliminar un tramo
    document.getElementById('horarios-container').addEventListener('click', (e) => {
        if (e.target.matches('.remove-horario')) {
            e.target.closest('.horario-item').remove();
        }
    });

    // Delegación de evento para eliminar un cierre
    document.getElementById('cierres-container').addEventListener('click', (e) => {
        if (e.target.matches('.remove-cierre')) {
            e.target.closest('.cierre-item').remove();
        }
    });
});
</script>
@endpush

@endsection