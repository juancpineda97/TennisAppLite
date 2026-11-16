window.eliminarElemento = function (titulo, texto, event, textoBotonEliminar = 'Eliminar', textoBotonCancelar = 'Cancelar') {

	event.preventDefault();

	Swal.fire({
		title: titulo,
		text: texto,
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: textoBotonEliminar,
		cancelButtonText: textoBotonCancelar
	}).then((result) => {
		if (result.isConfirmed) {
			// Envía el formulario si el usuario confirma la acción
			document.getElementById('delete-form').submit();
		}
	})
};