<!DOCTYPE html>
<html lang="en">
<head>
    <link rel="stylesheet" type="text/css" href="css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>    
    <link href="https://fonts.googleapis.com/css2?family=Raleway:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">    
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Iniciar sesión</title>
</head>
<body class="formLoginReg">
    <section class="formContainer">
        <article class="imgForms"></article>
        <div class="formDesign">
            <form action="{{ route('login.post') }}" method="POST">
                <h3 class="titleForm">Iniciar sesión</h3>
                @csrf
                    <div class="form-group">
                        <label for="email_address">Email</label>
                        <input type="text" id="email_address" name="email" required autofocus>
                        @if ($errors->has('email'))
                            <span class="text-danger">{{ $errors->first('email') }}</span>
                        @endif
                    </div>
                    <div class="form-group">
                        <label for="password">Contraseña</label>
                        <input type="password" id="password" name="password" required>
                        @if ($errors->has('password'))
                            <span class="text-danger">{{ $errors->first('password') }}</span>
                        @endif
                    </div>
                        <div class="rememberme">
                            <input type="checkbox" name="remember"> Recuérdame
                        </div>
                    <button class="btnForm"type="submit">Iniciar sesión</button>
                    <div class="ContinuarInvitado" onclick="irOpInvitado()">
                        <p>Continuar como Invitado</p>
                    </div>
                    
            </form>

            
        </div>
    </section>
    <script type="text/JavaScript" src="js/app.js"></script>    
</body>
</html>
