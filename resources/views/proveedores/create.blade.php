<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar proveedor - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Registrar proveedor</h1>

        <form action="{{ route('proveedores.store') }}" method="POST">

            @csrf

            <div class="form-group">

                <label for="nombre">Nombre *</label>

                <input type="text" name="nombre" id="nombre"
                    class="form-control"
                    value="{{ old('nombre') }}" required>

                @error('nombre')
                <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="correo">Correo</label>

                <input type="email" name="correo" id="correo"
                    class="form-control"
                    value="{{ old('correo') }}">

                @error('correo')
                <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>

            <div class="form-group">

                <label for="telefono">Teléfono</label>

                <input type="text" name="telefono" id="telefono"
                    class="form-control"
                    value="{{ old('telefono') }}">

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
                    rows="4">{{ old('informacion_general') }}</textarea>

                @error('informacion_general')
                <div class="text-danger">{{ $message }}</div>
                @enderror

            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Guardar proveedor
            </button>

            <a href="{{ route('proveedores.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>

        </form>

    </div>
</body>

</html>