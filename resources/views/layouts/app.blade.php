<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		
		<title>@yield('title', 'ePaper Admin Panel')</title>
		
		<!-- Fonts -->
		<link rel="preconnect" href="https://fonts.bunny.net">
		<link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet"/>
		
		@yield('styles')
		
		@yield('top-scripts')
		
		<!-- Scripts -->
		@vite(['resources/css/app.css', 'resources/js/app.js'])
	</head>
	<body class="font-sans antialiased">
		<div class="min-h-screen bg-gray-100">
			@include('layouts.navigation')
			
			<!-- Page Heading -->
			@isset($header)
				<header class="bg-white shadow z-40 {{!empty($header->attributes['sticky']) ? 'sticky top-0': ''}}">
					<div class="max-w-7xl mx-auto py-2 px-4 sm:px-6 lg:px-8">
						{{ $header }}
					</div>
				</header>
			@endisset
			
			<!-- Page Content -->
			<main>
				{{ $slot }}
			</main>
		</div>
		
		@yield('scripts')
    </body>
</html>
