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
    <link rel="stylesheet" type="text/css" href="css/style.css">
</head>
<body id="historialV">
@extends('admin.navegationbaradmin')
@section('content')

    <div id="titleHistorial">Cuentas</div>
    <div class="search-container">
  </div>
    <div class="agregarSearchSection">
        <button type="button" class="bntAgregar" onClick="location.href='{{ url('registration') }}'">
            <span class="button__text">Añadir cuenta</span>
            <span class="button__icon">
                <ion-icon name="person-add-outline"></ion-icon>
            </span>
        </button>
        
    </div>
    <div class="table-container">
        <table id="tableHistory">
            <thead>
                <tr class="trHistory">
                    <th class="thHistory">Nombre</th>
                    <th class="thHistory">Email</th>
                    <th class="thHistory">Rol</th>
                    <th class="thHistory">Acciones</th>

                </tr>
            </thead>
            <tbody>
            @foreach($users as $user)
                <tr class="trHistory" onclick="window.location='{{ route('users.show', $user->id) }}';">
                <th class="tdHistory" >{{ $user->name }}</th>
                <th class="tdHistory">{{ $user->email }}</th>
                <th class="tdHistory">{{ $user->role == 1 ? 'Usuario normal' : 'Aministrador' }}</th>
                    <td class="tdHistory" >
                        <a><img class="formImg" src="images/ver.svg" alt="ver" title="Ver a detalle"></a>
                        <a href="{{ route('users.edit', $user->id) }}"><img class="formImg2" src="images/edit.svg" alt="pagar" title="Editar información"></a>
                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button class="btnBorrar" type="submit" onclick="return confirm('Estas seguro de eliminar este Usuario?');"><img class="formImg3" src="images/trash-solid.svg" alt="borrar" title="Borrar usuario"></a></button>
                    
                        </form>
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
        <script type="text/JavaScript" src="js/app.js"></script>
        <script type="module" src="https://unpkg.com/ionicons@5.0.0/dist/ionicons/ionicons.esm.js"></script>
</body>
</html>
