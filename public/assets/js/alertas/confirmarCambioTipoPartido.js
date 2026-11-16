window.confirmarCambioTipoPartido = function (event) {

	event.preventDefault();

	Swal.fire({
		title: 'Modificar tipo de partido',
		text: '¿Está seguro de modificar el tipo de partido? Los datos guardados de jugadores se perderán.',
		icon: 'question',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Modificar',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if (result.isConfirmed) {
			document.getElementById('confirm-tipo-partido-form').submit();
		}
	})
};