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

            <div class="form-group">
                <label for="equipo_id">Equipo</label>

                <select name="equipo_id"
                    id="equipo_id"
                    class="form-control"
                    required>

                    <option value="">Seleccione un equipo</option>

                    @foreach ($equipos as $equipo)
                    <option value="{{ $equipo->id }}"
                        {{ old('equipo_id', request()->query('equipo_id')) == $equipo->id ? 'selected' : '' }}>
                        {{ $equipo->codigo }} - {{ $equipo->nombre }}
                    </option>
                    @endforeach

                </select>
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