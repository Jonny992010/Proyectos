<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <title>SICOBAP</title>
</head>
</head>
<body id="firstpage">
    <section id="firstop">
        <article id="infofirst">
            <h1 id="titlefirst">¿Cómo deseas ingresar?</h1>
            <p>Selecciona la opción que más te convenga</p>
            <div onclick="irInvitado()" id="cardinvitado">
                <h2 class="chooseop">INVITADO</h2>
                <img class="firstimages"src="/images/invitado.svg">
                <p class="infocard">Ideal por si lo quieres ver los adeudos</p>
                <P><span class="note">NOTA: NO</span> necesitas iniciar sesión</P>
            </div>
            <div onclick="irCuenta()" id="carduser">
                <h2 class="chooseop">CUENTA</h2>
                <img class="firstimages"src="/images/cuenta.svg">
                <p class="infocard">Ideal para tener acceso a todas las funciones</p>
                <P><span class="note">NOTA:</span> Necesitas una cuenta</P>
            </div>
        </article>
    </section>
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>

</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>
</html>