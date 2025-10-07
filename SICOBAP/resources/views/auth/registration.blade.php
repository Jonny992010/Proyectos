<!DOCTYPE html>
<html lang="es">
<head>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>    
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro de cuenta</title>
</head>
<body class="formLoginReg">
    <section class="formContainerv2">
        <article class="imgForms"></article>
        <div class="formDesign">
            <form action="{{ route('register.post') }}" method="POST">
                <h3 class="titleForm">Añadir cuenta</h3>
                @csrf
                <div class="form-group">
                    <label for="name">Nombre</label>
                        <input type="text" id="name" name="name" required autofocus>
                        @if ($errors->has('name'))
                            <span class="text-danger">{{ $errors->first('name') }}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="email_address">Email</label>
                        <input type="email" id="email_address" name="email" required>
                        @if ($errors->has('email'))
                            <span class="text-danger">{{ $errors->first('email') }}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" required min="6">
                        @if ($errors->has('password'))
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="role">Rol</label>
                        <select id="role" name="role" required>
                            <option value="1">Usuario normal</option>
                            <option value="2">Administrador</option>
                        </select>
                        @if ($errors->has('role'))
                            <span class="text-danger">{{ $errors->first('role') }}</span>
                        @endif
                    </div>
                    <button class="btnForm"type="submit">Registrar cuenta</button>
                    <div class="ContinuarInvitado" onclick="history.back()">
                        <p>Volver</p>
                    </div> 
            </form>
        </div>
        
    </section>
    <script type="text/JavaScript" src="js/app.js"></script>    
</body>
</html>

