<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{asset('css/style.css')}}">
   <title>Registrar propietario</title>

</head>
<body class="formPropietario">
    <div class="containerPropietario">
        <h1 class="titleFormHabitantes">Editar propietario</h1>

        <form class="formProp" action="/propietarios/editar/{{ $propietario->curp }}" method ="POST">
        @csrf
        {{ method_field('PUT') }}
            <div class="form first">
                <div class="details personal">
                    <span class="title">Datos personales:</span>

                    <div class="fields">
                        <div class="input-field">
                            <label class="labelProp">CURP</label>
                            <input class="inputProp" id="curp" name="curp" value="{{$propietario->curp}}" >
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Nombre</label>
                            <input  class="inputProp" id="nombrepropietario" name="nombrepropietario" value="{{$propietario->nombrepropietario}}" >
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Primer apellido</label>
                            <input class="inputProp" type="text" id="apellido1" name="apellido1" value="{{$propietario->apellido1}}" >
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Segundo apellido(Opcional)</label>
                            <input class="inputProp" type="text" id="apellido2" name="apellido2" value="{{$propietario->apellido2}}" >
                        </div>
                    </div>
                </div>

                <div class="details ID">
                    <span class="title">Datos del domicilio</span>

                    <div class="fields">
                        <div class="input-field">
                            <label class="labelProp">Calle</label>
                            <input class="inputProp" type="text" id="nombrecalle" name="nombrecalle" value="{{$propietario->nombrecalle}}" >
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Número</label>
                            <input class="inputProp" type="text" id="numero" name="numero" value="{{$propietario->numero}}" >
                        </div>
                        <div class="input-field">
                            <label class="labelProp">Localidad</label>
                            <select class="inputProp" name="localidad" id="localidad" >
                            <option value="1" {{ $propietario->localidad == 1 ? 'selected' : '' }}>Noria de Mosqueda</option>
                            <option value="2" {{ $propietario->localidad == 2 ? 'selected' : '' }}>Santa Bárbara</option>
                            </select>
                        </div>
                    </div>
                </div> 
                <div class="details ID">
                    <span class="title">Información de contacto</span>

                    <div class="fields">
                        <div class="input-field">
                            <label class="labelProp">Email(Opcional)</label>
                            <input class="inputProp" type="email" id="correo" name="correo" value="{{$propietario->correo}}" >
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Teléfono fijo(Opcional)</label>
                            <input class="inputProp" type="text" id="telefonofijo" name="telefonofijo" value="{{$propietario->telefonofijo}}" >
                        </div>
                        <div class="input-field">
                            <label class="labelProp">Teléfono celular(Opcional)</label>
                            <input class="inputProp" type="text" id="celular" name="celular" value="{{$propietario->celular}}" >
                        </div>
                        <button type="button" class="btnProp" onClick="location.href='{{ url('/propietarios') }}'">
                            <span >Volver</span>
                        </button>
                        <button class="btnProp"  type="submit">
                            <span>Guardar cambios</span>
                        </button>
                    </div>
                </div> 
            </div>
                    
        </form>
    </div>
    <script src="{{asset('js/app.js')}}"></script>
</body>
</html>