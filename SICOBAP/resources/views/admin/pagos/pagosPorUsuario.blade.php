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
@extends($layout)
@section('content')
<div class="search-container">
    </div>
    @if($primerPago)
        <div id="titleHistorial">
            Pagos de {{ $primerPago->propietario->nombrepropietario }} {{ $primerPago->propietario->apellido1 }} {{ $primerPago->propietario->apellido2 }}
        </div>
    @else
        <div id="titleHistorial">
            Lista de pagos.
        </div>
    @endif
        <div class="agregarSearchSection">
            <button type="button" class="bntAgregar" onClick="location.href='{{ url('/pagos') }}'">
                <span class="button__text">Volver a lista general de pagos</span>
                <span class="button__icon">
                    <ion-icon name="arrow-back-outline"></ion-icon>
                </span>
            </button>
            <div class="bntAgregar">
            <span class="button__text">
                @if($primerPago && $primerPago->propietario)
                    Domicilio: {{ $primerPago->propietario->nombrecalle }} #{{ $primerPago->propietario->numero }}, Noria de Mosqueda
                @else
                    Este usuario no cuenta con pagos.
                @endif
            </span>
                <span class="button__icon">
                    <ion-icon name="person-circle-outline"></ion-icon>
                </span>
            </div>
    </div>
    </div>
        
        
        <div class="table-container">
        

        <table id="tableHistory">
        
            <thead>
                <tr class="trHistory">
                    <th class="thHistory">#</th>
                    <th class="thHistory">Fecha del adeudo</th>
                    <th class="thHistory">Total pagado</th>
                    <th class="thHistory">Estado</th>
                    <th class="thHistory">Acciones</th>
                </tr>
            </thead>
            <tbody>
            @forelse($pagado as $pago)
                <tr class="trHistory">
                    
                    
                    <td class="tdHistory">{{$pago->idpago}}</td>
                    <td class="tdHistory">{{ ucfirst(\Carbon\Carbon::parse($pago->fecha)->locale('es')->isoFormat('MMMM Y')) }}</td>
                    <td class="tdHistory">{{ $pago->montoextra + $pago->monto }}</td>
                    <td class="status-paid">
                        @if($pago->estado == 1)
                            Sin pagar
                        @elseif($pago->estado == 2)
                            Pagado
                        @endif</td>
                    
                    <td class="tdHistory">
                        <a href="/pagos/ver/{{$pago->idpago}}"><img class="formImg" src="{{ asset('images/ver.svg') }}" alt="ver" title="Ver"></a>
                        <a href="/pagos/descargar/{{$pago->idpago}}"><img class="formImg2" src="{{ asset('images/descargar.svg') }}" alt="pagar"></a>
                        <a onclick="return confirm('¿Estas seguro de eliminar este pago?');" href="/pagos/eliminar/{{$pago->idpago}}"><img class="formImg3" src="{{ asset('images/trash-solid.svg') }}" alt="pagar"></a>
                    </td>
                </tr>
                @empty
            <tr>
                <td colspan="5"class="tdHistory">No hay pagos disponibles</td>
            </tr>
        @endforelse
            </tbody>
        </table>
    </div>

        @endsection
        <script type="text/javascript" src="{{ asset('js/app.js') }}"></script>
        <script type="module" src="https://unpkg.com/ionicons@5.0.0/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>

