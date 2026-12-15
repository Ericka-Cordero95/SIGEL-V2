<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar usuario - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Editar usuario</h1>

        <form action="{{ route('usuarios.update', $usuario) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label for="name">Nombre</label>

                <input type="text" id="name" name="name"
                    class="form-control"
                    value="{{ old('name', $usuario->name) }}" required>

                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Correo</label>

                <input type="email" id="email" name="email"
                    class="form-control"
                    value="{{ old('email', $usuario->email) }}" required>

                @error('email')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Nueva contraseña</label>

                <input type="password" id="password" name="password"
                    class="form-control" minlength="8">

                <small class="form-text text-muted">
                    Deje este campo vacío para conservar la contraseña actual.
                </small>

                @error('password')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Confirmar nueva contraseña
                </label>

                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    class="form-control">
            </div>

            <div class="form-group">
                <label for="rol">Rol</label>

                <select id="rol" name="rol" class="form-control" required>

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

            <button type="submit" class="btn btn-outline-secondary">
                Guardar cambios
            </button>

            <a href="{{ route('usuarios.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>

        </form>

    </div>
</body>

</html>