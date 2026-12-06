<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Editar equipo - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1>Editar equipo</h1>

        @if ($errors->any())
        <div class="alert alert-danger">
            {{ $errors->first() }}
        </div>
        @endif

        <form action="{{ route('equipos.update', $equipo->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="codigo">Código</label>
                <input type="text" name="codigo" id="codigo"
                    class="form-control"
                    value="{{ old('codigo', $equipo->codigo) }}" required>
            </div>

            <div class="form-group">
                <label for="nombre">Nombre</label>
                <input type="text" name="nombre" id="nombre"
                    class="form-control"
                    value="{{ old('nombre', $equipo->nombre) }}" required>
            </div>

            <div class="form-group">
                <label for="categoria_id">Categoría</label>
                <select name="categoria_id" id="categoria_id"
                    class="form-control" required>

                    @foreach ($categorias as $categoria)
                    <option value="{{ $categoria->id }}"
                        {{ old('categoria_id', $equipo->categoria_id) == $categoria->id ? 'selected' : '' }}>
                        {{ $categoria->nombre }}
                    </option>
                    @endforeach

                </select>
            </div>

            <div class="form-group">
                <label for="estado">Estado</label>
                <select name="estado" id="estado" class="form-control" required>
                    <option value="habilitado"
                        {{ old('estado', $equipo->estado) == 'habilitado' ? 'selected' : '' }}>
                        Habilitado
                    </option>

                    <option value="no_habilitado"
                        {{ old('estado', $equipo->estado) == 'no_habilitado' ? 'selected' : '' }}>
                        No habilitado
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Guardar cambios
            </button>

            <a href="{{ route('equipos.index') }}" class="btn btn-outline-secondary">
                Volver
            </a>
        </form>
    </div>
</body>

</html>