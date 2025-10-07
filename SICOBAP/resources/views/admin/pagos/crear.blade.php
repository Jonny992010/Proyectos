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
        <h2 class="titlePagos">Registro de pago</h2>


        <form action="/pagos/crear" method="POST">
            @csrf
            
            <div class="group">
                <label class="labelPagos" for="curp">CURP:</label>
                <select class="selectPagos" name="curp" class="form-select">
                    <option value="">Asignar a todos los usuarios</option>
                    @foreach ($propietarios as $propietario)
                    <option value="{{$propietario->curp}}">{{$propietario->curp}}</option>
                    @endforeach
                </select>
            </div>
            <div class="group">
                <label  class="labelPagos" for="fecha">Fecha:</label>
                <input class="inputPagos" type="date" name= "fecha" id="fecha" value="{{ \Carbon\Carbon::now()->format('Y-m-d') }}">
            </div>
            <div class="group" hidden>
                <label class="labelPagos" for="fechadepago">Fecha de pago:</label>
                <input class="inputPagos" type="date" id="fechadepago" name= "fechadepago">
            </div>
            <div class="group">
                <label class="labelPagos" for="monto">Monto:</label>
                <input class="inputPagos" type="text" id="monto" name= "monto" value="580">
            </div>
            <div class="group" hidden>
                <label class="labelPagos" for="estado">Estado:</label>
                <select class="selectPagos" id="estado" name="estado">
                        <option value="1">Sin pagar</option>
                </select>
            </div>
            <div class="group" hidden>
                <label class="labelPagos" for="monto">Monto extra:</label>
                <input class="inputPagos" type="text" id="montoextra" name= "montoextra">
            </div>
            <div class="group" hidden>
                <label class="labelPagos" for="monto">Razón extra:</label>
                <input class="inputPagos" type="text" id="razonextra" name= "razonextra">
            </div>
            <div class="groupPagos">
                <button class="btnPagos" type="submit">Añadir monto</button>
                <button class="btnPagos" type="button" onClick="location.href='{{ url('/pagos') }}'">Ver pagos</button>
            </div>
            <p class="volverAdmin" onClick="location.href='{{ url('/adeudos') }}'">Volver</p>
            
        </form>
    </div>
    <script src="{{asset('js/app.js')}}"></script>
</body>

</html>

