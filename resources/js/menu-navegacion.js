document.addEventListener('DOMContentLoaded', function () {
	const menuToggle = document.getElementById('menu-toggle-movil');
	const menuContent = document.getElementById('menu-content-movil');
	const menu_blur = document.getElementById('menu-blur-movil');

	// Función para abrir/cerrar el menú
	function toggleMenu() {
		menuContent.classList.toggle('activo');
		menuToggle.classList.toggle('activo');
		menu_blur.classList.toggle('activo');
	}

	// Función para cerrar el menú
	function closeMenu() {
		menuContent.classList.toggle('activo');
		menuToggle.classList.toggle('activo');
		menu_blur.classList.toggle('activo');
	}

	// Abrir/Cerrar el menú al hacer clic en el botón de menú
	menuToggle.addEventListener('click', function (e) {
		// Prevenir que el clic en el botón cierre inmediatamente el menú
		e.stopPropagation();
		toggleMenu();
	});

	// Cerrar el menú al hacer clic fuera de él
	document.addEventListener('click', function (e) {
		// Verificar si el clic fue fuera del menú
		if (!menuContent.contains(e.target) && !menuToggle.contains(e.target) && menuContent.classList.contains('activo')) {
			closeMenu();
		}
	});
});