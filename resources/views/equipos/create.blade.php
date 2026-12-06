<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Registrar equipo - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1>Registrar equipo</h1>

        @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('equipos.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" name="codigo" id="codigo"
                    class="form-control" value="{{ old('codigo') }}" required>
            </div>

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre"
                    class="form-control" value="{{ old('nombre') }}" required>
            </div>

            <div class="form-group">
                <label for="categoria_id">Categoría</label>
                <select name="categoria_id" id="categoria_id" class="form-control" required>
                    <option value="">Seleccione una categoría</option>

                    @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ old('categoria_id') == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <select name="estado" id="estado" class="form-control">
                    <option value="habilitado">Habilitado</option>
                    <option value="no_habilitado">No habilitado</option>
                </select>
            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Guardar equipo
            </button>

            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary">
                Volver
            </a>
        </form>
    </div>
</body>

</html>