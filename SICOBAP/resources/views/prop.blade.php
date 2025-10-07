<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registro</title>
    <style>
        body {
            background-color: #ACCDE5;
            color: #333;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 20px;
            width: 400px;
        }
        .container h2 {
            color: #003366;
            margin-bottom: 20px;
            text-align: center;
        }
        .group {
            margin-bottom: 15px;
        }
        .group label {
            display: block;
            margin-bottom: 5px;
        }
        .group input {
            width: calc(100% - 20px);
            padding: 10px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        .group input:focus {
            border-color: #003366;
        }
        .group button {
            background-color: #003366;
            border: none;
            color: white;
            padding: 10px 20px;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        .group button:hover {
            background-color: #002244;
        }
        .success {
            background-color: #d4edda;
            color: #155724;
            padding: 10px;
            border-radius: 4px;
            margin-bottom: 20px;
            text-align: center;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Registro de Usuario</h2>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <form action="{{ url('/register') }}" method="POST">
            @csrf
            <div class="datosPropietario">
                <h3>Datos del propietario</h3>
                <div class="group">
                    <label for="curp">CURP:</label>
                    <input type="text" id="curp" name="curp" required>
                </div>
                <div class="group">
                    <label for="name">Nombre:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="group">
                    <label for="name">Primer apellido:</label>
                    <input type="text" id="name" name="name" required>
                </div>
                <div class="group">
                    <label for="name">Segundo apellido:</label>
                    <input type="text" id="name" name="name" required>
                </div>
            </div>
           
            <div class="group">
                <label for="email">Correo:</label>
                <input type="email" id="email" name="email" required>
            </div>
            <div class="group">
                <label for="address">Calle</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="group">
                <label for="address">Número:</label>
                <input type="text" id="address" name="address" required>
            </div>
            <div class="group">
                <label for="phone">Teléfono:</label>
                <input type="text" id="phone" name="phone" required>
            </div>
            <div class="group">
                <button type="submit">Registrar</button>
                <button onclick="history.back()">Volver</button>
            </div>
        </form>
    </div>
</body>
</html>

