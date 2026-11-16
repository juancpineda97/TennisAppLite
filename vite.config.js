import { defineConfig } from 'vite';
import laravel from 'laravel-vite-plugin';

export default defineConfig({
	plugins: [
		laravel({
			input: [
				'resources/css/app.css',
				'resources/js/app.js',
				'resources/css/general.css',
				'resources/css/inicio.css',
				'resources/fonts/FixelVariable.ttf',
				'resources/fonts/FixelVariableItalic.ttf',
				'resources/js/menu-navegacion.js',
				'resources/js/eliminar-foto-formulario.js',
				'resources/css/resultados-busqueda-reserva.css',
				'resources/css/mis-reservas.css',
				'resources/css/noticias.css',
				'resources/css/noticia.css',
				'resources/css/paginacion.css',
			],
			refresh: true,
		}),
	],
});
