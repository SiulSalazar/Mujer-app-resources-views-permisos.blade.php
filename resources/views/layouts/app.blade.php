<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>GestionApp</title>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito:200,300,400,600,700,800,900" rel="stylesheet">

    <!-- FontAwesome -->
    <link href="{{ asset('public/vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">

    <!-- Bootstrap y SB-Admin -->
    <link href="{{ asset('public/css/sb-admin-2.min.css') }}" rel="stylesheet">

    <!-- Metadatos opcionales -->
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="description" content="Aplicación de gestión">
    <meta name="author" content="Tu equipo">
</head>

<body>
    <div id="app">
        <section style="background-color:#33475b; min-height: 100vh;">
            <div class="d-flex justify-content-center align-items-center" style="min-height: 100vh;">
                @yield('content')
            </div>
        </section>
    </div>

    <!-- jQuery y Bootstrap -->
    <script src="{{ asset('public/vendor/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('public/vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- SB-Admin -->
    <script src="{{ asset('public/js/sb-admin-2.min.js') }}"></script>
</body>

</html>
