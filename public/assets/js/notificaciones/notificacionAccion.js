window.notificacionAccion = function (icono, titulo) {
	Swal.fire({
		toast: true,
		icon: icono,
		title: titulo,
		position: "top-end",
		showConfirmButton: false,
		timer: 3000,
		timerProgressBar: true,
		didOpen: (toast) => {
			toast.onmouseenter = Swal.stopTimer;
			toast.onmouseleave = Swal.resumeTimer;
		}
	});
};