<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle de la cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="container mx-auto mt-10">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-blue-600">Detalles de la cuenta</h1>
        </div>
        <div class="bg-white shadow-md rounded-lg overflow-hidden p-8">
            <h2 class="text-2xl font-bold mb-4">{{ $user->name }}</h2>
            <p><strong>Email:</strong> {{ $user->email }}</p>
            <p><strong>Rol de la cuenta: </strong> {{ $user->role == 1 ? 'Usuario normal' : 'Administrador' }}</p>
            <a href="{{ route('users.index') }}" class="bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 mt-4 inline-block">Regresar a lista</a>
        </div>
    </div>
</body>
</html>
