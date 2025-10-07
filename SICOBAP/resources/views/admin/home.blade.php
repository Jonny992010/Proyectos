<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    
    <title>HOME</title>
</head>
<body id="homeadmin">
    @extends('admin.navegationbaradmin')
    @section('content')
        <div class="homeimage"></div>
        <section class="infoSectionv2">
            <article id="infohomepage">
                <h1 class="titleshome">¡Bienvenido a <span class="sicobap">SICOBAP</span>!</h1>
                <p class="sobrenosotros">SICOBAP (Sistema de Cobro de Agua Potable) surgió ante la necesidad de agilizar el proceso 
                    para el pago de agua potable en la comunidad de Noria de Mosqueda, integrándose así varias
                    opciones para que la experiencia durante este proceso sea de lo más cómoda y agradable para 
                    cada uno de los ciudadanos.
                </p>  
            </article>
        </section>
        
        <section id="actionsv2">
            <h2 class="titleactions">¿Qué deseas hacer?</h2>
            <nav class="cardsconteinerv2">
                <article class="actionscardsv3"  onclick="openModal('modal1')">
                    <h3 class="cardsactiontitle">Agregar usuario</h3>
                    <img class="homeimages" src="images/agregarusuario.svg" alt="agregarusuario">
                    <p class="infoactioncard" id="historial">Puedes agregar nuevos usuarios al sistema.</p>
                </article>
                <article class="actionscardsv4" id="verUsuarios" onclick="openModal('modal2')">
                    <h3 class="cardsactiontitle">Ver usuarios</h3>
                    <img class="homeimages" src="images/verusuario.svg" alt="verusuarios">
                    <p class="infoactioncard">Ve información de los usuarios, tanto información de los usuarios
                        como de las cuentas administrativas.
                    </p>
                </article>
                <article class="actionscardsv3" id="control" onClick="location.href='{{ url('/adeudos') }}'">
                    <h3 class="cardsactiontitle">Agregar monto de pago</h3>
                    <img class="homeimages" src="images/agregarmonto.svg" alt="agregarmonto">
                    <p class="infoactioncard">Agrega el monto que los usuarios tiene que pagar mensualmente, así como pagar algún adeudo de un propietario
                    </p>
                </article>
            </nav>
            <div class="modaladmin" id="modal1">
                <div class="modal-contentadmin">
                <span class="close-btn" onclick="closeModal('modal1')">&times;</span>
                <h2 class="titledudas">¿Qué tipo de usuario deseas agregar?</h2>
                <button class="btnAdmi" onclick="irAgregarCuenta()">Cuenta</button>
                <button class="btnAdmi" onclick="irAgregarPropietario()">Propietario</button>
                </div>
            </div>

        <div class="modaladmin" id="modal2">
                <div class="modal-contentadmin">
                <span class="close-btn" onclick="closeModal('modal2')">&times;</span>
                <h2 class="titledudas">¿Qué tipo de usuarios deseas ver?</h2>
                <button class="btnAdmi" onClick="location.href='{{ url('/propietarios') }}'">Usuarios</button>
                <button class="btnAdmi" onClick="location.href='{{ url('/users') }}'">Cuentas</button>
                </div>
        </section>
        <section class="curpSection">
            <article class="dudas">
                <h2 class="titledudas">¿Necesitas buscar una CURP?</h2>
                <button onclick="irCurp()" id="btnCurp">BUSCAR CURP</button>
            </article>
        </section>
        </div>
        <footer>
        </footer>
    @endsection
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>

</html>