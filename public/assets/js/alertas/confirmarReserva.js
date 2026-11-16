window.confirmarReserva = function (event, id) {

	event.preventDefault();

	Swal.fire({
		title: 'Confirmar reserva',
		text: '¿Desea confirmar la reserva?',
		icon: 'question',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Reservar',
		cancelButtonText: 'Cancelar'
	}).then((result) => {
		if (result.isConfirmed) {
			document.getElementById('confirm-form-' + id).submit();
		}
	})
};