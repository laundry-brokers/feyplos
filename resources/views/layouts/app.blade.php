<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <link rel="icon" href="/img/favicon_feyplos.png" type="image/png">
    <meta name="viewport" content="width=device-width, initial-scale=1">
     <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

    <!-- CSRF Token -->
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laundry fix') }}</title>

    <!-- Scripts -->
    <script src="{{ asset('js/app.js') }}" defer></script>

    <!-- Fonts -->
    <link rel="dns-prefetch" href="//fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css?family=Nunito" rel="stylesheet" type="text/css">

    <!-- Styles -->
    <link href="{{ asset('css/app.css') }}" rel="stylesheet">
    <!-- Fonts -->
    <style>
        .nav-link {
            position: relative;
            color: #162D59;
            transition: color 0.3s ease;
            font-weight: 600;
            font-size: 19px;
        }

        .nav-link:hover,
        .nav-link.active-link {
            color: #DE8B30;
        }

        .nav-link.active-link::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 25%;
            width: 50%;
            height: 3px;
            background-color: #DE8B30;
            border-radius: 2px;
        }

        .hero-banner {
            background-image: url('/img/fix/banner_inicio.webp');
            width: 100%;
            height: 50vh;
            background-repeat: no-repeat;
            background-size: cover;
            background-position: center, center;
        }

        .banner-blue {
            background-color: #D5E5FF;
            width: 100%;
            height: 20vh;
        }

        .banner-blue-images {
            background-color: #2875AC;
            width: 100%;
            height: 25vh;
        }

        .header-image-partes-y-refacciones {
            background-color: #9CC9FF;
            width: 100%;
            height: 50px;
        }

        .header-image-mantenimiento {
            background-color: #9CC9FF;
            width: 100%;
            height: 50px;
        }

        .header-image-puesta-en-marcha {
            background-color: #9CC9FF;
            width: 100%;
            height: 50px;
        }

        .partes-refacciones-label {
            font-size: 22px;
            color: #1f1f1f;
        }

        .mantenimiento-label {
            font-size: 22px;
            color: #1f1f1f;
        }

        .puesta-en-marcha-label {
            font-size: 22px;
            color: #1f1f1f;
        }

        .cuadrado-azul {
            width: 20px;
            height: 20px;
            background-color: #005B96;
            border-radius: 2px;
        }

        .socios {
            background-color: #FFFFFF;
            width: 100%;
            height: 25vh;
        }

        .bg-section-testimonial {
            background-color: #D5E5FF !important;
            width: 100%;
            height: auto;
        }

        .testimonio-card {
            border: none;
            background: #1E638E;
        }

        .testimonio-card h3 {
            color: #FFFFFF;
            font-weight: 700;
            margin-bottom: 1.5rem;
        }

        blockquote {
            font-style: italic;
            color: #FFFFFF;
            position: relative;
            padding-left: 2rem;
            font-weight: 300;
        }

        .contact-bg {
            background-image: url('/img/fix/fondo_contacto.webp');
            background-size: cover;
            background-position: center;
            min-height: 100%;
            height: 100%;
        }

        .btn-primary {
            background-color: #DD892A !important;
            border-color: #DD892A !important;
        }

        .footer {
            background-image: url('/img/fix/fondo_datos-50.webp');
            max-width: 100%;
            height: 45vh;
            background-position: center center;
            background-repeat: no-repeat;
            background-size: cover;
        }

        .float {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 40px;
            right: 40px;
            background-color: #25d366;
            color: #FFF;
            border-radius: 50px;
            text-align: center;
            font-size: 30px;
            box-shadow: 2px 2px 3px #999;
            z-index: 100;
        }

        .my-float {
            margin-top: 16px;
        }

        .bg-blue-900 {
            background-color: #12204D;
            width: 100%;
            height: 100px;
        }
    </style>
</head>

<body>
    <div id="app">
        @include('layouts.navbar')

        <main class="py-4">
            @yield('content')
        </main>

        @include('layouts.footer')

        @include('partials.cart')
        @include('partials.whatsapp')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"
        integrity="sha384-oBqDVmMz9ATKxIep9tiCxS/Z9fNfEXiDAYTujMAeBAsjFuCZSmKbSSUnQlmh/jp3" crossorigin="anonymous">
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.min.js"
        integrity="sha384-cuYeSxntonz0PPNlHhBs68uyIAVpIIOZZ5JqeqvYYIcEL727kskC66kF92t6Xl2V" crossorigin="anonymous">
    </script>
</body>

</html>
