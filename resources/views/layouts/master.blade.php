<!DOCTYPE html>
<html lang="es" dir="ltr" data-nav-layout="vertical" data-theme-mode="light" data-header-styles="light" data-menu-styles="light" data-toggled="close">

    <head>

        <!-- META DATA -->
		<meta charset="UTF-8">
        <meta name='viewport' content='width=device-width, initial-scale=1.0'>
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="description" content="Gestión de alumnos, sesiones y pagos">
        <meta name="robots" content="noindex, nofollow">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        
        <!-- TITLE -->
		<title> Minttu | Clinclas </title>

        <!-- FAVICON -->
        <link rel="icon" href="{{asset('build/assets/images/brand-logos/favicon.png')}}" type="image/x-icon">

        <!-- BOOTSTRAP CSS -->
	    <link  id="style" href="{{asset('build/assets/libs/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">

        <!-- ICONS CSS -->
        <link href="{{asset('build/assets/icon-fonts/icons.css')}}" rel="stylesheet">
        
        <!-- APP SCSS -->
        @vite(['resources/sass/app.scss'])


        @include('layouts.components.styles')

        <!-- Limpia ajustes del selector de temas de la plantilla (ya no se usa) -->
        <script>
            try {
                Object.keys(localStorage).forEach(function (k) {
                    if (/^ynex/i.test(k) || ['primaryRGB', 'primaryRGB1', 'bodyBgRGB', 'bodylightRGB', 'loaderEnable'].includes(k)) localStorage.removeItem(k);
                });
            } catch (e) {}
        </script>

        <!-- MAIN JS -->
        <script src="{{asset('build/assets/main.js')}}"></script>

        <!-- TEMA DE MARCA -->
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700;800&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.css') }}">
        <link rel="stylesheet" href="{{ asset('css/clinclas.css') }}?v={{ filemtime(public_path('css/clinclas.css')) }}">

        @yield('styles')

	</head>

	<body>

        <!-- PAGE -->
		<div class="page">

            <!-- HEADER -->

            @include('layouts.components.header')

            <!-- END HEADER -->

            <!-- SIDEBAR -->

            @include('layouts.components.sidebar')

            <!-- END SIDEBAR -->

            <!-- MAIN-CONTENT -->

            <div class="main-content app-content">

                @yield('content')

            </div> 
            <!-- END MAIN-CONTENT -->

            <!-- SEARCH-MODAL -->

            @include('layouts.components.search-modal')

            <!-- END SEARCH-MODAL -->

            <!-- FOOTER -->
            
            @include('layouts.components.footer')

            <!-- END FOOTER -->

            @include('layouts.components.bottom-nav')

		</div>
        <!-- END PAGE-->

        <!-- SCRIPTS -->

        @include('layouts.components.scripts')

        @yield('scripts')

        <!-- STICKY JS -->
		<script src="{{asset('build/assets/sticky.js')}}"></script>

        <!-- APP JS -->
		<!--@vite('resources/js/app.js')-->


        <!-- CUSTOM-SWITCHER JS (también inicializa el menú lateral) -->
        @vite('resources/assets/js/custom-switcher.js')

        <!-- AVISOS -->
        <script src="{{ asset('build/assets/libs/sweetalert2/sweetalert2.min.js') }}"></script>
        @include('layouts.components.flash')
        <script src="{{ asset('js/clinclas.js') }}?v={{ filemtime(public_path('js/clinclas.js')) }}"></script>

        
        <!-- END SCRIPTS -->

	</body>
</html>
