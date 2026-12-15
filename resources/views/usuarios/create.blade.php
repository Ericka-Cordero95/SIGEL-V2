<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar usuario - SIGEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

    <h2 class="mb-4">Registrar usuario</h2>

    <form action="{{ route('usuarios.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>
            <input type="text" id="name" name="name"
                   class="form-control"
                   value="{{ old('name') }}" required>

            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo</label>
            <input type="email" id="email" name="email"
                   class="form-control"
                   value="{{ old('email') }}" required>

            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Contraseña</label>
            <input type="password" id="password" name="password"
                   class="form-control" minlength="8" required>

            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Confirmar contraseña
            </label>

            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   class="form-control" minlength="8" required>
        </div>

        <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>

            <select id="rol" name="rol" class="form-select" required>

                <option value="">Seleccione un rol</option>

                <option value="administrador"
                    {{ old('rol') === 'administrador' ? 'selected' : '' }}>
                    Administrador
                </option>

                <option value="operador"
                    {{ old('rol') === 'operador' ? 'selected' : '' }}>
                    Operador
                </option>

                <option value="profesor"
                    {{ old('rol') === 'profesor' ? 'selected' : '' }}>
                    Profesor
                </option>

            </select>

            @error('rol')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 mb-4">

            <button type="submit" class="btn btn-primary">
                Guardar
            </button>

            <a href="{{ route('usuarios.index') }}"
               class="btn btn-outline-secondary">
                ← Volver
            </a>

        </div>

    </form>

</body>

</html>