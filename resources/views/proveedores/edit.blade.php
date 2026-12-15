<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar proveedor - SIGEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

    <h2 class="mb-4">Editar proveedor</h2>

    <form action="{{ route('proveedores.update', $proveedor) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nombre" class="form-label">Nombre *</label>

            <input type="text" name="nombre" id="nombre"
                   class="form-control"
                   value="{{ old('nombre', $proveedor->nombre) }}" required>

            @error('nombre')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="correo" class="form-label">Correo</label>

            <input type="email" name="correo" id="correo"
                   class="form-control"
                   value="{{ old('correo', $proveedor->correo) }}">

            @error('correo')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>

            <input type="text" name="telefono" id="telefono"
                   class="form-control"
                   value="{{ old('telefono', $proveedor->telefono) }}">

            @error('telefono')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="informacion_general" class="form-label">
                Información general
            </label>

            <textarea name="informacion_general"
                      id="informacion_general"
                      class="form-control"
                      rows="4">{{ old('informacion_general', $proveedor->informacion_general) }}</textarea>

            @error('informacion_general')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 mb-4">

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>

            <a href="{{ route('proveedores.index') }}"
               class="btn btn-outline-secondary">
                ← Volver
            </a>

        </div>

    </form>

</body>

</html>