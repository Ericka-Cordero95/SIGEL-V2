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

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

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

        <hr class="my-4">

        <h2>Imágenes del equipo</h2>

        <form action="{{ route('equipos.imagenes.store', $equipo->id) }}"
            method="POST" enctype="multipart/form-data">

            @csrf

            <div class="form-group">
                <label for="imagenes">Seleccionar imágenes</label>

                <input type="file"
                    name="imagenes[]"
                    id="imagenes"
                    class="form-control-file"
                    accept=".jpg,.jpeg,.png,.webp"
                    multiple required>

                <small class="form-text text-muted">
                    Formatos permitidos: JPG, JPEG, PNG y WEBP.
                    Tamaño máximo: 2 MB por imagen.
                </small>
            </div>

            <button type="submit" class="btn btn-primary">
                Subir imágenes
            </button>
        </form>

        <div class="row mt-4">
            @forelse ($equipo->imagenes as $imagen)
            <div class="col-md-3 mb-3">
                <div class="card">
                    <img
                        src="{{ route('equipos.imagenes.show', [$equipo->id, $imagen->id]) }}"
                        class="card-img-top"
                        alt="Imagen del equipo {{ $equipo->nombre }}"
                        style="height: 160px; object-fit: contain;">

                    <div class="card-body text-center">
                        <form
                            action="{{ route('equipos.imagenes.destroy', [$equipo->id, $imagen->id]) }}"
                            method="POST"
                            onsubmit="return confirm('¿Está seguro de eliminar esta imagen?');">

                            @csrf
                            @method('DELETE')

                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                Eliminar imagen
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12">
                <p class="text-muted">Este equipo todavía no tiene imágenes.</p>
            </div>
            @endforelse
        </div>

    </div>
</body>

</html>