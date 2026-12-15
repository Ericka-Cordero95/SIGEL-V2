<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar usuario - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Registrar usuario</h1>

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="name">Nombre</label>

                <input type="text" id="name" name="name"
                    class="form-control"
                    value="{{ old('name') }}" required>

                @error('name')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="email">Correo</label>

                <input type="email" id="email" name="email"
                    class="form-control"
                    value="{{ old('email') }}" required>

                @error('email')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>

                <input type="password" id="password" name="password"
                    class="form-control" minlength="8" required>

                @error('password')
                <div class="text-danger">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password_confirmation">
                    Confirmar contraseña
                </label>

                <input type="password" id="password_confirmation"
                    name="password_confirmation"
                    class="form-control" minlength="8" required>
            </div>

            <div class="form-group">
                <label for="rol">Rol</label>

                <select id="rol" name="rol" class="form-control" required>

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

            <button type="submit" class="btn btn-outline-secondary">
                Guardar usuario
            </button>

            <a href="{{ route('usuarios.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>

        </form>

    </div>
</body>

</html>