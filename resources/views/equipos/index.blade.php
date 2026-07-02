<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Equipos</title>

    @vite(['resources/css/app.css','resources/js/app.js'])

</head>
<body class="bg-gray-100">

<div class="max-w-7xl mx-auto p-6">

    <h1 class="text-3xl font-bold text-center mb-8">
        Listado de Equipos
    </h1>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

        @forelse($equipos as $equipo)

        <div class="bg-white rounded-xl shadow-md border border-gray-100 transition hover:shadow-lg overflow-hidden">

            @if($equipo->imagen_ruta)

                <img
                    src="{{ asset($equipo->imagen_ruta) }}"
                    class="w-full h-48 object-cover">

            @endif

            <div class="p-4">

                <h2 class="text-lg font-bold text-gray-800">
                    {{ $equipo->nombre }}
                </h2>

                <p class="text-gray-500 mt-2">
                    <strong>Número de Serie:</strong>
                    {{ $equipo->numero_serie }}
                </p>

                <p class="mt-2 text-gray-700">
                    {{ $equipo->descripcion }}
                </p>

            </div>

        </div>

        @empty

        <p>No hay equipos registrados.</p>

        @endforelse

    </div>

    <h2 class="text-2xl font-bold mt-10 mb-6">
        Agregar Equipo
    </h2>

    <form action="{{ route('equipos.store') }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white p-6 rounded-xl shadow-md">

        @csrf

        <label class="font-semibold">
            Nombre
        </label>

        <input
            type="text"
            name="nombre"
            class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">

        <br><br>

        <label class="font-semibold">
            Número de Serie
        </label>

        <input
            type="text"
            name="numero_serie"
            class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200">

        <br><br>

        <label class="font-semibold">
            Descripción
        </label>

        <textarea
            name="descripcion"
            class="w-full rounded-md border-gray-300 shadow-sm border p-2 focus:border-blue-500 focus:ring focus:ring-blue-200"></textarea>

        <br><br>

        <label class="font-semibold">
            Imagen
        </label>

        <input
            type="file"
            name="imagen"
            accept=".jpg,.jpeg,.png"
            class="w-full rounded-md border-gray-300 shadow-sm border p-2">

        <br><br>

        <button
            type="submit"
            class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-4 rounded-md transition">

            Guardar

        </button>

    </form>

</div>

</body>
</html>