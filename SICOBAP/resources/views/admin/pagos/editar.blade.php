<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <title>Registro</title>
</head>
<body id="bodyPagos">
    <div class="container">
        <h2 class="titlePagos">¿Deseas pagar la siguiente deuda?</h2>


        <form method="POST">
        @csrf
        {{ method_field('PUT') }}
            <div class="group" hidden>
                <label class="labelPagos" for="curp">CURP:</label>
                <input class="inputPagos" type="text" id="curp" name="curp" value="{{ $pago->propietario->curp}}" disabled>
            </div>
            <div class="group">
                <label class="labelPagos" for="nombre">Nombre y domicilio:</label>
                <input class="inputPagos" type="text" id="nombred"  value="{{ $pago->propietario->nombrepropietario }} {{ $pago->propietario->apellido1 }} {{ $pago->propietario->apellido2 }} | {{ $pago->propietario->nombrecalle }} {{ $pago->propietario->numero }}"    disabled>
            </div>
            <div class="group" hidden>
                <label class="labelPagos" for="curp">Domicilio:</label>
                <input class="inputPagos" type="text" id="domicilio" name="domicilio" value="{{ $pago->propietario->nombrecalle }} {{ $pago->propietario->numero }}"  disabled>
            </div>
            <div class="group">
                <label  class="labelPagos" for="fecha">Fecha del adeudo:</label>
                <input class="inputPagos" type="text" name= "fecha" id="fecha" value="{{ ucfirst(\Carbon\Carbon::parse($pago->fecha)->locale('es')->isoFormat('MMMM Y')) }}" disabled>
            </div>

            <div class="group">
                <label class="labelPagos" for="monto">Monto:</label>
                <input class="inputPagos" type="text" name="monto" id="monto" value="100" readonly>
            </div>
            <div class="group">
                <label class="labelPagos" for="montoextra">Monto extra:</label>
                <input class="inputPagos" type="number" name="montoextra" id="montoextra" value="{{ $pago->montoextra }}">
            </div>
            <div class="group">
                <label class="labelPagos" for="total" readonly>Total:</label>
                <input class="inputPagos" type="text" name="total" id="total" disabled>
            </div>

            <div class="group">
                <label  class="labelPagos" for="fecha">Razón del monto extra:</label>
                <input class="inputPagos" type="text" name= "razonextra" id="razonextra" value="{{ $pago->razonextra }}">
            </div>
            
            <div class="group" hidden>
                <label class="labelPagos" for="fechadepago">Fecha de pago:</label>
                <input class="inputPagos" type="date" id="fechadepago" name= "fechadepago" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
            </div>
            <div class="group" hidden>
                <label class="labelPagos" for="estado">Estado:</label>
                <select class="selectPagos" id="estado" name="estado">
                        <option value="2">Pagado</option>
                </select>
            </div>
            <div class="groupPagos">
                <button class="btnPagos" type="submit">Pagar</button>
                <button class="btnPagos" type="button" onClick="location.href='{{ url('/pagos') }}'">Ver pagos</button>
            </div>
            <p class="volverAdmin" onClick="location.href='{{ url('/adeudos') }}'">Volver</p>
            
        </form>
    </div>
    <script src="{{asset('js/app.js')}}"></script>
</body>

</html>

