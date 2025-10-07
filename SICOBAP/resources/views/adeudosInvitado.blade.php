<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adeudos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body id="historialV">
<div class="search-container">
  </div>
    <div id="titleHistorial">Adeudos</div>
    <div class="agregarSearchSection">
        <button type="button" class="bntAgregar" onClick="location.href='{{ url('/pagos/crear') }}'">
            <span class="button__text">Añadir adeudo</span>
            <span class="button__icon">
                <ion-icon name="add-outline"></ion-icon>
            </span>
        </button>
        <form class="formSearch" action="/search" method="GET">
        <input class="textSearch" type="text" placeholder="Buscar.." name="search" value="{{ request()->input('search') ? request()->input('search') : ''}}">
        <button class="button__icon" type="submit"><ion-icon name="search-outline"></ion-icon></button>
        </form>
    </div>
    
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
                    <th class="thHistory">Acciones</th>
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
                    <td class="tdHistory">
                        <a href="/pagos/ver/{{$pago->idpago}}"><img class="formImg" src="images/ver.svg" alt="ver" title="Ver"></a>
                        <img class="formImg2" src="images/pagar.svg" alt="pagar" onclick="openModal()">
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
    <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
        <script type="module" src="https://unpkg.com/ionicons@5.0.0/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>
