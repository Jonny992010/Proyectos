<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pagos</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/intro.js/7.2.0/introjs.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
</head>
<body id="historialV">
@extends('admin.navegationbaradmin')
@section('content')

    <div id="titleHistorial">Usuarios</div>
    <div class="search-container">
  </div>
    <div class="agregarSearchSection">
        <button type="button" class="bntAgregar" onClick="location.href='{{ url('/propietarios/crear') }}'">
            <span class="button__text">Añadir propietario</span>
            <span class="button__icon">
                <ion-icon name="person-add-outline"></ion-icon>
            </span>
        </button>
        <form class="formSearch" action="/searchP" method="GET">
        <input class="textSearch" type="text" placeholder="Buscar.." name="search" value="{{ request()->input('search') ? request()->input('search') : ''}}">
        <button class="button__icon" type="submit"><ion-icon name="search-outline"></ion-icon></button>
        </form>
    </div>
    <div class="table-container">
        <table id="tableHistory">
            <thead>
                <tr class="trHistory">
                    <th class="thHistory">CURP</th>
                    <th class="thHistory">Nombre</th>
                    <th class="thHistory">Apellido Materno</th>
                    <th class="thHistory">Apellido Paterno</th>
                    <th class="thHistory">Nombre Calle</th>
                    <th class="thHistory">Número</th>
                    <th class="thHistory">Localidad</th>
                    <th class="thHistory">Acciones</th>

                </tr>
            </thead>
            <tbody>
            @foreach ($propietarios as $propietario)
                <tr class="trHistory">
                <th class="tdHistory">{{$propietario->curp}}</th>
                <th class="tdHistory">{{$propietario->nombrepropietario}}</th>
                <th class="tdHistory">{{$propietario->apellido1}}</th>
                <th class="tdHistory">{{$propietario->apellido2}}</th>
                <th class="tdHistory">{{$propietario->nombrecalle}}</th>
                <th class="tdHistory">{{$propietario->numero}}</th>
                <th class="tdHistory">@if($propietario->localidad == 1)
                                    Noria de Mosqueda
                                    @elseif($propietario->localidad == 2)
                                    Santa Bárbara 
                                    @endif</td></th>
                    <td class="tdHistory" >
                        <a href="/propietarios/ver/{{$propietario->curp}}"><img class="formImg" src="images/ver.svg" alt="ver" title="Ver a detalle"></a>
                        <a href="/propietarios/editar/{{$propietario->curp}}"><img class="formImg2" src="images/edit.svg" alt="pagar" title="Editar información"></a>
                        <a onclick="return confirm('¿Estas seguro de eliminar este usuario?');" href="/propietarios/eliminar/{{$propietario->curp}}"><img class="formImg3" src="images/trash-solid.svg" alt="pagar" title="Borrar usuario"></a>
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
        @endsection
        <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
        <script type="module" src="https://unpkg.com/ionicons@5.0.0/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>
