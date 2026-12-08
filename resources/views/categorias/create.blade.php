<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Nueva categoría - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <h1>Registrar categoría</h1>

    @error('nombre')
    <p style="color: red;">{{ $message }}</p>
    @enderror

    @error('dias_max_prestamo')
    <p style="color: red;">{{ $message }}</p>
    @enderror

    <form action="{{ route('categorias.store') }}" method="POST">
        @csrf

        <label for="nombre">Nombre:</label>
        <input type="text" id="nombre" name="nombre"
            value="{{ old('nombre') }}" required>

        <label for="dias_max_prestamo">Días máximos de préstamo:</label>
        <input type="number" id="dias_max_prestamo"
            name="dias_max_prestamo"
            value="{{ old('dias_max_prestamo') }}"
            min="1" required>

        <div class="mt-3">
            <button type="submit" class="btn btn-outline-secondary">
                Guardar categoría
            </button>

            <a href="{{ route('categorias.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>
        </div>
    </form>
</body>

</html>