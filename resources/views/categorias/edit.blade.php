<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar categoría - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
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

        <div class="mt-3">
            <button type="submit" class="btn btn-outline-secondary">
                Guardar cambios
            </button>

            <a href="{{ route('categorias.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>
        </div>
    </form>
</body>

</html>