<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <<link rel="stylesheet" href="{{asset('css/style.css')}}">
    
    <title>HOME</title>
</head>
<body id="homed">
    @extends('navegationbar')
    @section('content')
        <div class="homeimage"></div>
        <section class="infoSection">
            <article id="infohomepage">
                <h1 class="titleshome">¡Bienvenido a <span class="sicobap">SICOBAP</span>!</h1>
                <p class="sobrenosotros">SICOBAP (Sistema de Cobro de Agua Potable) surgió ante la necesidad de agilizar el proceso 
                    para el pago de agua potable en la comunidad de Noria de Mosqueda, integrándose así varias
                    opciones para que la experiencia durante este proceso sea de lo más cómoda y agradable para 
                    cada uno de los ciudadanos.
                </p>  
            </article>
        </section>
        
        <section id="actions">
            <h2 class="titleactions">¿Qué puedo hacer?</h2>
            <nav class="cardsconteiner">
                <article class="actionscardsv1" onClick="irAdeudos()">
                    <h3 class="cardsactiontitle">Ver historial de adeudos</h3>
                    <img class="homeimages" src="images/historial.svg" alt="historial">
                    <p class="infoactioncard" id="historial">Puedes ver información acerca de los adeudos anteriores de los habitantes</p>
                </article>
                <article class="actionscardsv2" id="pagar" onClick="irAdeudos()">
                    <h3 class="cardsactiontitle">Pagar</h3>
                    <img class="homeimages" src="images/pagar.svg" alt="pagar">
                    <p class="infoactioncard">Puedes pagar el servicio del agua de los ciudadanos
                    </p>
                </article>
                <article class="actionscardsv1" id="control" onClick="irPagos()">
                    <h3 class="cardsactiontitle">Llevar control pagos</h3>
                    <img class="homeimages" src="images/control.svg" alt="control">
                    <p class="infoactioncard">Puedes llevar un control de la información de los pagos de los habitantes</p>
                </article>
            </nav>
        </section>
        <section class="">
            <article class="dudas">
                <h2 class="titledudas">¿Necesitas buscar una CURP?</h2>
                <button onclick="irCurp()" id="btnCurp">BUSCAR CURP</button>
            </article>
        <footer>
            
        </footer>
    @endsection
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>

</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>
</html>