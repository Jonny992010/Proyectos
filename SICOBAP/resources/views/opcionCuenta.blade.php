<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Cuenta</title>
</head>
<body id="opCuenta">
    <div class = "top">
        <img id ="imgOpCuenta"src="{{ asset('images/pre.png') }}" alt="pre">
        <a>SICOBAP</a>
    </div>
    <div class = "textOpCuenta">
        <h1>Bienvenido a</h1>
        <h1>SICOBAP (Sistema</h1>
        <h1>de Cobro de Agua </h1> 
        <h1>Potable)</h1> 
        <div class = "but" onclick="irLogin()">
        <p >Iniciar sesión</p>
        </div> 
        <div class = "but" onclick="irInvitado()" >
        <p href="">Modo Invitado</p>
        </div>
    </div> 
    <div class = "logo">
    <img src="{{ asset('images/sicoo.png') }}" alt="pre">
    </div>
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>

</body>
</html>