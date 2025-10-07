<!DOCTYPE html>
<html >
<head>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <title>SICOBAP</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
</head>
<body>
    <header>
        <div class="logo">SICOBAP</div>
            <input type="checkbox" id="nav_check" hidden>
            <nav>
                <ul>
                @guest
                    <li>
                        <a href="{{ route('login') }}">Iniciar sesión</a>
                    </li>
                    <li>
                        <a href="{{ route('logout') }}">Salir</a>
                    </li>
                    @else
                    <li>
                        <a href="/home">Inicio</a>
                    </li>
                    <li>
                        <a href="/adeudos">Adeudos</a>
                    </li>
                    <li>
                        <a href="/pagos">Pagos</a>
                    </li>
                    <li>
                        <a href="{{ route('logout') }}">Salir</a>
                    </li>
                @endguest
                </ul>
            </nav>
            <label for="nav_check" class="navbar2">
                <div></div>
                <div></div>
                <div></div>
            </label>
    </header>
    @yield('content')
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>

</body>
</html>