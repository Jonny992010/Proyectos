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
        <h1 class="titleFormHabitantes">Agregar propietario</h1>

        <form class="formProp" form action="/propietarios/crear" method ="POST">
        @csrf
            <div class="form first">
                <div class="details personal">
                    <span class="title">Datos personales:</span>

                    <div class="fields">
                        <div class="input-field">
                            <label class="labelProp">CURP</label>
                            <input class="inputProp" id="curp" name="curp" type="text" placeholder="Ingresa CURP" value="{{old('curp')}}" class="@error('curp') error1 @enderror">
                            @error('curp')
                                <div class="error">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Nombre</label>
                            <input  class="inputProp" id="nombrepropietario" name="nombrepropietario" type="text" placeholder="Ingresa nombre" value="{{old('nombrepropietario')}}" 
                            class="@error('nombrepropietario') error1 @enderror">
                            @error('nombrepropietario')
                                <div class="error">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Primer apellido</label>
                            <input class="inputProp" type="text" id="apellido1" name="apellido1" placeholder="Ingresa el primer apellido" value="{{old('apellido1')}}" 
                            class="@error('apellido1') error1 @enderror">
                            @error('apellido1')
                                <div class="error">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Segundo apellido(Opcional)</label>
                            <input class="inputProp" type="text" id="apellido2" name="apellido2" placeholder="Ingresa el segundo apellido">
                        </div>
                    </div>
                </div>

                <div class="details ID">
                    <span class="title">Datos del domicilio</span>

                    <div class="fields">
                        <div class="input-field">
                            <label class="labelProp">Calle</label>
                            <input class="inputProp" type="text" id="nombrecalle" name="nombrecalle" placeholder="Ingresa calle. Ejemplo: 'Carranza'" value="{{old('nombrecalle')}}" 
                            class="@error('nombrecalle') error1 @enderror">
                            @error('nombrecalle')
                                <div class="error">{{$message}}</div>
                            @enderror
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Número</label>
                            <input class="inputProp" type="text" id="numero" name="numero" placeholder="Ingresa el número. Ejemplo: '10B'" value="{{old('numero')}}" 
                            class="@error('numero') error1 @enderror">
                            @error('numero')
                                <div class="error">{{$message}}</div>
                            @enderror
                        </div>
                        <div class="input-field">
                            <label class="labelProp">Localidad</label>
                            <select class="inputProp" name="localidad" id="localidad">
                                <option value="1">Noria de Mosqueda</option>
                                <option value="2">Santa Bárbara</option>
                            </select>

                        </div>
                    </div>
                </div> 
                <div class="details ID">
                    <span class="title">Información de contacto</span>

                    <div class="fields">
                        <div class="input-field">
                            <label class="labelProp">Email(Opcional)</label>
                            <input class="inputProp" type="email" id="correo" name="correo" placeholder="Ingresa un correo electronico" value="{{old('correo')}}">
                        </div>

                        <div class="input-field">
                            <label class="labelProp">Teléfono fijo(Opcional)</label>
                            <input class="inputProp" type="text" id="telefonofijo" name="telefonofijo" placeholder="Ingresa un número de casa" value="{{old('telefonofijo')}}">
                        </div>
                        <div class="input-field">
                            <label class="labelProp">Teléfono celular(Opcional)</label>
                            <input class="inputProp" type="text" id="celular" name="celular" placeholder="Ingresa un número de celular" value="{{old('celular')}}">
                        </div>
                        <button class="btnProp"  type="submit">
                            <span>Registrar</span>
                        </button>
                        <button class="btnPropv2" onclick="irCurp()">
                            <span>Buscar CURP</span>
                        </button>
                        <button type="button" class="btnProp" onClick="location.href='{{ url('/propietarios') }}'">
                            <span >Ver lista de usuarios</span>
                        </button>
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