<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

	<!-- Scripts -->
	@vite(['resources/js/app.js'])

	<!-- Script sweetalert2 -->
	<script src="/assets/js/sweetalert2.js"></script>

	<!-- Bootstrap CSS -->
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

	<!-- CSS -->
	@vite('resources/css/general.css')
	@vite('resources/css/paginacion.css')

	<!-- CSS Específico -->
	@stack('css-especificos')

    <!-- Styles -->
    <!-- <link href="{{-- mix('css/app.css') --}}" rel="stylesheet"> -->
	@livewireStyles
</head>
<body class="container-fluid d-flex p-0">

	<x-menu-navegacion-pc />
	<x-menu-navegacion-movil />

	<div class="container-fluid contenedor-principal d-flex flex-column flex-grow-1 p-0">
		@include('partials.header')

		<main class="contenido container-fluid flex-grow-1 pt-md-0 px-4 p-5">
			@yield('content')
		</main>
	</div>

	@livewireScripts

    <!-- Scripts Específicos JS -->
    @stack('scripts-especificos')
	@vite('resources/js/menu-navegacion.js')

	<!-- Bootstrap JS -->
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
