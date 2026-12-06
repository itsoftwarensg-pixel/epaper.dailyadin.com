<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
	<head>
		<meta charset="utf-8">
		<meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="csrf-token" content="{{ csrf_token() }}">
		
		<title>@yield('title', 'ePaper')</title>
		
		<link rel="icon" type="image/x-icon" href="{{$favicon ?? ''}}">
		
		<meta name="description" content="{{$description ?? ''}}"/>
		<meta name="keywords" content="{{$meta_keywords ?? ''}}"/>
		<!-- Open Graph / Facebook / WhatsApp -->
		<meta property="og:type" content="article"/>
		<meta property="og:title" content="{{$meta_title ?? ''}}"/>
		<meta property="og:description" content="{{$meta_description ?? ''}}"/>
		<meta property="og:url" content="{{$og_url ?? url()->full()}}"/>
		<meta property="og:image" content="{{$og_image ?? ''}}"/>
		<meta property="og:image:width" content="1200"/>
		<meta property="og:image:height" content="630"/>

		<!-- Twitter -->
		<meta name="twitter:card" content="summary_large_image"/>
		<meta name="twitter:title" content="{{$meta_title ?? ''}}"/>
		<meta name="twitter:description" content="{{$meta_description ?? ''}}"/>
		<meta name="twitter:image" content="{{$og_image ?? ''}}"/>
		
		<link rel="preconnect" href="https://fonts.googleapis.com">
		<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
		<link href="https://fonts.googleapis.com/css2?family=Noto+Serif+Bengali:wght@100..900&display=swap"
		      rel="stylesheet">
		
		<style>
            body {
                font-family: 'Noto Serif Bengali', sans-serif !important;
            }
		</style>
		
		@yield('custom-css')
		@stack('styles')
		
		<!-- Scripts -->
		@vite(['resources/css/app.css', 'resources/js/app.js'])
		
		@isset($ga4)
			<!-- Global site tag (gtag.js) - Google Analytics -->
			<script async src="https://www.googletagmanager.com/gtag/js?id={{$ga4}}"></script>
			<script>
                window.dataLayer = window.dataLayer || [];

                function gtag() {
                    dataLayer.push(arguments);
                }

                gtag('js', new Date());

                gtag('config', '{{$ga4}}');
			</script>
		@endisset
	</head>
	<body>
		@isset($header)
			{{ $header }}
		@endisset
		
		<main>
			{{ $slot }}
		</main>
		
		@isset($footer)
			{{ $footer }}
		@endisset
		
		@yield('custom-js')
		@stack('scripts')
	</body>
</html>
