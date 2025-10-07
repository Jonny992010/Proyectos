<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>INVITADO</title>
</head>
<body id="homein">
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

        <section id="InvitadoSection">
            <article id="InfoInvitado">
                <div>
                    <h2 class="titleactions">Ve si un propietario cuenta con adeudos</h2>
                </div>
                <form action="/search" method="GET" id="forminvitado">
                    <label for="" id="labelcurp">CURP:</label>
                    <input id="curpin" type="text" name="search" placeholder="Busca la CURP del propietario del domicilio" value="{{ request()->input('search') ? request()->input('search') : ''}}">
                    <button type="submit" id="btninv">Enviar</button>
                </form>
            </article>
        </section>

        <section class="dudasSection">
        <div id="titleHistorial">Adeudos</div>
        <p class="invitadoNota">NOTA: Si el usuario con la CURP ingresada cuenta con adeudos apareceran en la siguiente tabla.</p>
    <div class="table-container">
        <table id="tableHistory">
            <thead>
                <tr class="trHistory">
                    <th class="thHistory">#</th>
                    <th class="thHistory">CURP</th>
                    <th class="thHistory">Fecha</th>
                    <th class="thHistory">Fecha de pago</th>
                    <th class="thHistory">Monto</th>
                    <th class="thHistory">Estado</th>
                </tr>
            </thead>
            <tbody>
            @foreach($sinPagar as $pago)
                <tr class="trHistory">
                    <td class="tdHistory">{{$pago->idpago}}</td>
                    <td class="tdHistory">{{$pago->propietario->curp }}</td>
                    <td class="tdHistory">{{$pago->fecha}}</td>
                    <td class="tdHistory">{{$pago->fechadepago}} </td>
                    <td class="tdHistory">{{$pago->monto}}</td>
                    <td class="status-pending">
                        @if($pago->estado == 1)
                            Sin pagar
                        @elseif($pago->estado == 2)
                            Pagado
                        @endif
                    </td>
                </tr>
                @endforeach
            </tbody>
            
        </table>
    </div>

    <div id="myModal" class="modal">
        <div class="modal-content">
            <span class="close" onclick="closeModal()">&times;</span>
            <h2>Seleccione su opción de pago</h2>
            <ul>
                <input name="intereses" type="radio" value="rbipeliculas" /><img class="imgHistorial" src="{{ asset('images/Oxxo.png') }}" alt="Oxxo">
                <input name="intereses" type="radio" value="rbipeliculas" /><img class="imgHistorial" src="{{ asset('images/paypal.png') }}" alt="Paypal">
                <input name="intereses" type="radio" value="rbipeliculas" /><img class="imgHistorial" src="{{ asset('images/vm.png') }}" alt="Visa/Mastercard">
            </ul>
            <div class="button-container">
                <button class="button" onclick="closeModal()">Continuar</button>
            </div>
        </div>
    </div>
        </section>
        <footer>
            
        </footer>
    @endsection
    
</body>
<script src="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/intro.min.js"></script>
</html>