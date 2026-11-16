document.addEventListener('DOMContentLoaded', () => {
	const form = document.getElementById('create-torneo-form');
	const errorDiv = document.getElementById('error-jugadores-torneo');

	form.addEventListener('submit', function (e) {
		// Cuenta los inputs ocultos con name="jugadores_torneo[]"
		const cnt = form.querySelectorAll('input[name="jugadores_torneo[]"]').length;

		// Validamos que sean 2, 4, 8 o 16
		if (![2, 4, 8, 16].includes(cnt)) {
			e.preventDefault();    // detenemos el envío
			errorDiv.textContent = 'Debes seleccionar exactamente 2, 4, 8 ó 16 jugadores. Ahora tienes ' + cnt + '.';
			errorDiv.style.display = 'block';

			errorDiv.style.transform = 'scale(1)';
			errorDiv.style.transition = 'transform 0.3s ease';

			setTimeout(() => {
				errorDiv.style.transform = 'scale(1.02)';
			}, 150);

			setTimeout(() => {
				errorDiv.style.transform = 'scale(1)';
			}, 300);

			// opcional: hacer focus en la lista
			form.querySelector('.list-group')?.scrollIntoView({ behavior: 'smooth' });
		} else {
			// todo OK: ocultamos mensaje en caso de que estuviera visible
			errorDiv.style.display = 'none';
		}
	});
});