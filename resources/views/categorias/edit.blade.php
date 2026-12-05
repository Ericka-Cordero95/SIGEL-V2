<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar categoría - SIGEL</title>
</head>

<body>
    <h1>Editar categoría</h1>

    <form action="{{ route('categorias.update', $categoria->id) }}" method="POST">
        @csrf
        @method('PUT')

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"
            value="{{ old('nombre', $categoria->nombre) }}" required>

        @error('nombre')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <label for="dias_max_prestamo">Días máximos:</label>
        <input type="number" id="dias_max_prestamo"
            name="dias_max_prestamo"
            value="{{ old('dias_max_prestamo', $categoria->dias_max_prestamo) }}"
            min="1" required>

        @error('dias_max_prestamo')
        <p style="color: red;">{{ $message }}</p>
        @enderror

        <button type="submit">Guardar cambios</button>
    </form>

    <p>
        <a href="{{ route('categorias.index') }}">Volver al listado</a>
    </p>
</body>

</html>