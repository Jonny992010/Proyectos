<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar cuenta</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 text-gray-800">
    <div class="container mx-auto mt-10">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-bold text-blue-600">Editar cuenta</h1>
        </div>
        <div class="bg-white shadow-md rounded-lg overflow-hidden p-8">
            <form form action="{{ route('users.update', $users->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="name">Nombre</label>
                    <input class="mt-1 block w-full p-2 border border-gray-300 rounded-md" type="text" name="name" id="name" value="{{ $users->name }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="email">Email</label>
                    <input class="mt-1 block w-full p-2 border border-gray-300 rounded-md" type="email" name="email" id="email" value="{{ $users->email }}" required>
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="password">Contraseña (Deje en blanco si desea conservar su contraseña actual)</label>
                    <input class="mt-1 block w-full p-2 border border-gray-300 rounded-md" type="password" name="password" id="password">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="password_confirmation">Confirmar contraseña (En caso de haber ingresado una nueva contraseña)</label>
                    <input class="mt-1 block w-full p-2 border border-gray-300 rounded-md" type="password" name="password_confirmation" id="password_confirmation">
                </div>

                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700" for="role">Rol</label>
                    <select class="mt-1 block w-full p-2 border border-gray-300 rounded-md" name="role" id="role" required>
                        <option value="2" {{ $users->role == 2 ? 'selected' : '' }}>Administrador</option>
                        <option value="1" {{ $users->role == 1 ? 'selected' : '' }}>Usuario normal</option>
                    </select>
                </div>

                <div class="flex items-center justify-between">
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Actualizar información</button>
                </div><br>
                <div class="flex items-center justify-between">
                    <button onClick="location.href='{{ url('/users') }}'" type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700">Volver</button>
                </div>
                
            </form>
        </div>
    </div>
</body>
</html>
