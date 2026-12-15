<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario - SIGEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

    <h2 class="mb-4">Editar usuario</h2>

    <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="name" class="form-label">Nombre</label>

            <input type="text" id="name" name="name"
                   class="form-control"
                   value="{{ old('name', $usuario->name) }}" required>

            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Correo</label>

            <input type="email" id="email" name="email"
                   class="form-control"
                   value="{{ old('email', $usuario->email) }}" required>

            @error('email')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">
                Nueva contraseña
            </label>

            <input type="password" id="password" name="password"
                   class="form-control" minlength="8">

            <small class="text-muted">
                Deje este campo vacío para conservar la contraseña actual.
            </small>

            @error('password')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">
                Confirmar nueva contraseña
            </label>

            <input type="password" id="password_confirmation"
                   name="password_confirmation"
                   class="form-control">
        </div>

        <div class="mb-3">
            <label for="rol" class="form-label">Rol</label>

            <select id="rol" name="rol" class="form-select" required>

                <option value="administrador"
                    {{ old('rol', $usuario->rol) === 'administrador' ? 'selected' : '' }}>
                    Administrador
                </option>

                <option value="operador"
                    {{ old('rol', $usuario->rol) === 'operador' ? 'selected' : '' }}>
                    Operador
                </option>

                <option value="profesor"
                    {{ old('rol', $usuario->rol) === 'profesor' ? 'selected' : '' }}>
                    Profesor
                </option>

            </select>

            @error('rol')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="d-flex gap-2 mb-4">

            <button type="submit" class="btn btn-primary">
                Guardar cambios
            </button>

            <a href="{{ route('usuarios.index') }}"
               class="btn btn-outline-secondary">
                ← Volver
            </a>

        </div>

    </form>

</body>

</html>