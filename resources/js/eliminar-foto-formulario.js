document.addEventListener('DOMContentLoaded', function () {
	const botonEliminar = document.getElementById('boton-eliminar');
	const inputFoto = document.getElementById('foto');

	botonEliminar.addEventListener('click', function () {
		inputFoto.value = '';
	});
});