<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-light bg-gradient d-flex items-center justify-center min-h-screen font-sans antialiased">
    <div class="container card bg-white bg-gradient d-flex flex-column justify-content-center text-center" id="mainContainerWelcome">
        <div class="row">
            <figure>
                <img class="rounded mx-auto d-block" src="{{ asset('imgs/logo_CarlesVallbona.png') }}" alt="Logo Institut Carles Vallbona">
            </figure>
        </div>

        <div class="row">
            <header>
                <h1 style="font-size: 2em;"><strong>Gestor Institut Carles Vallbona</strong></h1>
                <p class="text-muted" style="width: 50%; margin: 0 auto;">
                    Accedeix com a usuari registrat o entra com a convidat per consultar els
                    llistats.
                </p>
            </header>
        </div>

        <div class="container d-flex flex-column p-0">
            <div class="row p-3">
                <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
            </div>

            <div class="row pt-0 p-3">
                <a href="{{ route('register') }}" class="btn bg-dark text-white">Register</a>
            </div>

            <div class="row pt-0 p-3">
                <a href="{{ route('dashboard') }}" class="btn btn-success">Entrar com a guest (Només llistats)</a>
            </div>
        </div>

        <div class="row mb-4">
            <footer class="d-flex flex-column">
                <span>Guest: només pots veure listats.</span>
                <span>Login: pots crear, editar i eliminar.</span>
            </footer>
        </div>
    </div>
</body>

</html>