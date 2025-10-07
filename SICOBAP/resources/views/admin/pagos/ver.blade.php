<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
   <title>Ver pago</title>

</head>
<body class="formPropietario">
    <div class="containerPropietario">
        <h1 class="titleComp">Información de pago</h1>

        <form class="formComp" form action="/propietarios/crear" method ="POST">
        @csrf
            <div class="form first">
                <div class="detailspersonal">
                    <span class="title">Datos del pago:</span>

                    <div class="fieldsComp">
                        <div class="input-fieldComp">
                            <label class="labelProp">Fecha</label>
                            <input class="inputProp" id="fecha" name="fecha" value="{{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}" disabled>
                        </div>

                        <div class="input-fieldComp">
                            <label class="labelProp">Fecha de pago</label>
                            <input  class="inputProp" id="fechadepago" name="fechadepago" value="@if($pago->fechadepago){{ \Carbon\Carbon::parse($pago->fechadepago)->format('d/m/Y') }}@endif" disabled>
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Estado</label>
                            <input class="inputProp" name="estado" value="@if($pago->estado == 1)Sin pagar
                            @elseif($pago->estado == 2)Pagado @endif" disabled>
                        </div>

                        <div class="input-fieldComp">
                            <label class="labelProp">Monto</label>
                            <input class="inputProp" name="monto" value="{{ $pago->monto}}" disabled >
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Monto extra:</label>
                            <input class="inputProp" name="monto" value="{{ $pago->montoextra}}" disabled >
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Total:</label>
                            <input class="inputProp" type="number" name="monto" value="{{ $pago->montoextra + $pago->monto }}" disabled>

                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Razón del monto extra:</label>
                            <input class="inputProp" name="monto" value="{{ $pago->razonextra}}" disabled >
                        </div>

                        
                    </div>
                </div>

                <div class="details ID">
                    <span class="title">Datos del propietario</span>

                    <div class="fieldsComp">
                        <div class="input-fieldComp">
                            <label class="labelProp">CURP</label>
                            
                            <input class="inputProp" id="curp" name="curp" type="text" value="{{$pago->propietario->curp}}" disabled>
                        </div>

                        <div class="input-fieldComp">
                            <label class="labelProp">Nombre</label>
                            <input class="inputProp" type="text" id="nombre" name="nombre" type="text" value="{{$pago->propietario->nombrepropietario}}" disabled>
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Primer apellido</label>
                            <input class="inputProp"  id="primerapellido" name="primerapellido" type="text" value="{{$pago->propietario->apellido1}}" disabled>
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Segundo apellido</label>
                            <input class="inputProp"  id="segundoapellido" name="segundoapellido" type="text" value="{{$pago->propietario->apellido2}}" disabled>
                        </div>
                    </div>
                </div> 
                <div class="detailspersonal">
                    <span class="title">Información de domicilio</span>

                    <div class="fieldsComp">
                        <div class="input-fieldComp">
                            <label class="labelProp">Calle</label>
                            <input class="inputProp" id="calle" name="calle" value="{{$pago->propietario->nombrecalle}}" disabled>
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Número</label>
                            <input class="inputProp" id="numero" name="numero" value="{{$pago->propietario->numero}}" disabled>
                        </div>
                        <div class="input-fieldComp">
                            <label class="labelProp">Localidad</label>
                            <input class="inputProp" id="numero" name="localidad" value="@if($pago->propietario->localidad == 1)Noria de Mosqueda @elseif ($pago->propietario->localidad == 2)Santa Bárbara 
                        @endif" disabled>
                        </div>
                    </div>
                    <div class="volverAdmin" onclick="history.back()">
                        <p>Volver</p>
                    </div>
                </div> 
            </div>
                    
        </form>
    </div>
    <script src="{{asset('js/app.js')}}"></script>
</body>
</html>