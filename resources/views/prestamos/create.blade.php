<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar préstamo - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Registrar préstamo</h1>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('prestamos.store') }}" method="POST">
            @csrf
            @if ($puedeSeleccionarUsuario)
            <div class="form-group">
                <label for="usuario_id">Destinatario del préstamo</label>

                <select name="usuario_id"
                    id="usuario_id"
                    class="form-control"
                    required>

                    <option value="">Seleccione un usuario</option>

                    @foreach ($usuarios as $usuario)
                    <option value="{{ $usuario->id }}"
                        {{ old('usuario_id', auth()->id()) == $usuario->id ? 'selected' : '' }}>
                        {{ $usuario->name }} - {{ $usuario->email }}
                    </option>
                    @endforeach

                </select>
            </div>
            @endif

            <div class="form-group">
                <label for="equipos">Equipos</label>

                <select name="equipos[]"
                    id="equipos"
                    class="form-control"
                    multiple
                    size="6"
                    required>

                    @foreach ($equipos as $equipo)
                    <option value="{{ $equipo->id }}"
                        {{ in_array($equipo->id, old('equipos', array_filter([request()->query('equipo_id')])) ) ? 'selected' : '' }}>
                        {{ $equipo->codigo }} - {{ $equipo->nombre }}
                    </option>
                    @endforeach

                </select>

                <small class="form-text text-muted">
                    Mantené presionada la tecla Ctrl para seleccionar varios equipos.
                </small>
            </div>

            <div class="form-group">
                <label for="fecha_inicio">Fecha de inicio</label>

                <input type="date"
                    name="fecha_inicio"
                    id="fecha_inicio"
                    class="form-control"
                    value="{{ old('fecha_inicio', request()->query('fecha_inicio', '')) }}"
                    required>
            </div>

            <div class="form-group">
                <label for="fecha_fin_prevista">
                    Fecha de devolución prevista
                </label>

                <input type="date"
                    name="fecha_fin_prevista"
                    id="fecha_fin_prevista"
                    class="form-control"
                    value="{{ old('fecha_fin_prevista') }}"
                    required>
            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Guardar préstamo
            </button>

            @if (request()->query('origen') === 'calendario')
            <a href="{{ route('calendario.index', [
                    'semana' => request()->query('semana'),
                    'equipo_id' => request()->query('equipo_id')
                ]) }}" class="btn btn-outline-secondary">
                Volver
            </a>
            @else
            <a href="{{ route('prestamos.index') }}"
                class="btn btn-outline-secondary">
                Volver
            </a>
            @endif

        </form>

    </div>
</body>

</html>