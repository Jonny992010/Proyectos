<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de pago</title>
    <style>
        .table-container {
            width: 80%;
            margin: 0 auto;
            padding: 20px;
            box-sizing: border-box;
        }
        .styled-table {
            width: 100%;
            border-collapse: collapse; 
            table-layout: fixed;
        }
        .styled-table th, .styled-table td {
            border: 1px solid #ddd; 
            padding: 10px;
            text-align: left; 
            font-family: 'Times New Roman', serif;
            font-size: 16px;
            overflow: hidden;
        }
        .styled-table th {
            background-color: #7FA1C3;
            color:White;
            font-weight: 500;
        }
        .styled-table td {
            background-color: #fff;
        }
        .styled-table input[type="text"],
        .styled-table input[type="email"],
        .styled-table input[type="number"],
        .styled-table textarea {
            width: calc(100% - 20px);
            border: 1px solid #ccc;
            border-radius: 4px;
            padding: 8px;
            box-sizing: border-box;
            margin: 0;
            display: block;
            text-align: left;
        }
        .styled-table input[type="text"]:focus,
        .styled-table input[type="email"]:focus,
        .styled-table input[type="number"]:focus,
        .styled-table textarea:focus {
            border-color: #5b99c2;
            outline: none;
            box-shadow: 0 0 5px rgba(91, 153, 194, 0.5);
        }
        .styled-table tr:nth-child(even) {
            background-color: red;
        }
        .styled-table tr:hover {
            background-color: #e2e2e2;
        }
        .page-title {
            margin: 0 0 20px;
            font-size: 24px;
            color: white;
            background-color: #6482AD;
            padding: 15px;
            border-radius: 5px;
        }
        button {
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            background-color: #5b99c2;
            color: #fff;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #4a89c1;
        }
    </style>
</head>
<body>
    <div class="table-container">
        <h1 class="page-title">Comprobante de pago</h1>
        <form>
        @csrf
        <table class="styled-table">
                <thead>
                    <tr>
                        <th colspan="2">Datos del propietario</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>CURP</td>
                        <td><input type="text" name="curp" type="text" value="{{$pago->propietario->curp}}" disabled></td>
                    </tr>
                    <tr>
                        <td>Nombre</td>
                        <td><input type="text" id="nombre" name="nombre" type="text" value="{{$pago->propietario->nombrepropietario}} {{$pago->propietario->apellido1}} {{$pago->propietario->apellido2}}" disabled></td>
                    </tr>
                </tbody>
            </table>
            <table class="styled-table">
                <thead>
                    <tr>
                        <th colspan="2">Datos del pago</th> 
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Fecha</td>
                        <td><input type="text" id="fecha" name="fecha" value="{{ \Carbon\Carbon::parse($pago->fecha)->format('d/m/Y') }}" disabled></td>
                    </tr>
                    <tr>
                        <td>Fecha de pago</td>
                        <td><input type="text"  id="fechadepago" name="fechadepago" value="{{ \Carbon\Carbon::parse($pago->fechadepago)->format('d/m/Y') }}" disabled></td>
                    </tr>
                    <tr>
                        <td>Monto</td>
                        <td><input type="text" name="monto" value="{{ $pago->monto}}" disabled ></td>
                    </tr>
                    <tr>
                        <td>Monto extra</td>
                        <td><input type="text" name="montoextra" value="{{ $pago->montoextra}}" disabled ></td>
                    </tr>
                    <tr>
                        <td>Total</td>
                        <td><input type="text" name="total" value="{{ $pago->montoextra + $pago->monto }}" disabled ></td>
                    </tr>
                    <tr>
                        <td>Razón del pago extra</td>
                        <td><input type="text" name="razonextra" value="{{ $pago->razonextra}}" disabled ></td>
                    </tr>
                    <tr>
                        <td>Estado</td>
                        <td><input type="text" nname="estado" value="@if($pago->estado == 1)Sin pagar
                        @elseif($pago->estado == 2)Pagado @endif" disabled></td>
                    </tr>
                </tbody>
            </table>
            
            <table class="styled-table">
                <thead>
                    <tr>
                        <th colspan="2">Información del domicilio</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Calle</td>
                        <td><input type="text" id="calle" name="calle" value="{{$pago->propietario->nombrecalle}}" disabled></td>
                    </tr>
                    <tr>
                        <td>Número</td>
                        <td><input type="text" id="numero" name="numero" value="{{$pago->propietario->numero}}" disabled></td>
                    </tr>
                    <tr>
                        <td>Localidad</td>
                        <td><input type="text" id="localidad" name="localidad" value="@if($pago->propietario->localidad == 1)Noria de Mosqueda @elseif ($pago->propietario->localidad == 2)Santa Bárbara 
                        @endif" disabled>
                    </tr>
                </tbody>
            </table>

        </form>
    </div>
</body>
</html>
