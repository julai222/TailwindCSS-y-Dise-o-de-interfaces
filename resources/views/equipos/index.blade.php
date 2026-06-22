<!DOCTYPE html>
<html>
<head>
    <title>Gestión de Equipos</title>
</head>
<body>

<h1>Listado de Equipos</h1>

@forelse($equipos as $equipo)

    <p>
        <strong>Nombre:</strong> {{ $equipo->nombre }}
    </p>

    <p>
        <strong>Número de Serie:</strong>
        {{ $equipo->numero_serie }}
    </p>

    <p>
        <strong>Descripción:</strong>
        {{ $equipo->descripcion }}
    </p>

    @if($equipo->imagen_ruta)

        <img
            src="{{ asset($equipo->imagen_ruta) }}"
            width="200">

    @endif

    <hr>

@empty

    <p>No hay equipos registrados.</p>

@endforelse

<h2>Agregar Equipo</h2>

<form action="{{ route('equipos.store') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <label>Nombre</label>
    <input type="text" name="nombre">

    <br><br>

    <label>Número de Serie</label>
    <input type="text" name="numero_serie">

    <br><br>

    <label>Descripción</label>
    <textarea name="descripcion"></textarea>

    <br><br>

    <label>Imagen</label>
    <input
        type="file"
        name="imagen"
        accept=".jpg,.jpeg,.png">

    <br><br>

    <button type="submit">
        Guardar
    </button>

</form>

</body>
</html>