<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar proveedor - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Editar proveedor</h1>

        <form action="{{ route('proveedores.update', $proveedor) }}"
            method="POST">

            @csrf
            @method('PUT')

            <div class="form-group">

                <label for="nombre">Nombre *</label>

                <input type="text" name="nombre" id="nombre"
                    class="form-control"
                    value="{{ old('nombre', $proveedor->nombre) }}"
                    required>

                @error('nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="correo">Correo</label>

                <input type="email" name="correo" id="correo"
                    class="form-control"
                    value="{{ old('correo', $proveedor->correo) }}">

                @error('correo')
                <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="telefono">Teléfono</label>

                <input type="text" name="telefono" id="telefono"
                    class="form-control"
                    value="{{ old('telefono', $proveedor->telefono) }}">

                @error('telefono')
                <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="informacion_general">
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

            <button type="submit" class="btn btn-outline-secondary">
                Guardar cambios
            </button>

            <a href="{{ route('proveedores.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>

        </form>

    </div>
</body>

</html>