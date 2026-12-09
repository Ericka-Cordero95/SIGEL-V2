<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dispositivos reservados por usuario - SIGEL</title>
    <link rel="stylesheet"
        href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Dispositivos reservados por usuario</h1>

        @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('reportes.reservas') }}" method="GET" class="mb-3">

            <div class="form-row">
                <div class="form-group col-md-4">
                    <label for="usuario_id">Usuario</label>

                    <select name="usuario_id"
                        id="usuario_id"
                        class="form-control">
                        <option value="">Todos los usuarios</option>

                        @foreach ($usuarios as $usuario)
                        <option value="{{ $usuario->id }}"
                            {{ request('usuario_id') == $usuario->id ? 'selected' : '' }}>
                            {{ $usuario->name }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group col-md-4">
                    <label for="fecha_inicio">Fecha de inicio</label>

                    <input type="date"
                        name="fecha_inicio"
                        id="fecha_inicio"
                        class="form-control"
                        value="{{ request('fecha_inicio') }}">
                </div>

                <div class="form-group col-md-4">
                    <label for="fecha_fin">Fecha de fin</label>

                    <input type="date"
                        name="fecha_fin"
                        id="fecha_fin"
                        class="form-control"
                        value="{{ request('fecha_fin') }}">
                </div>
            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Filtrar
            </button>

            <a href="{{ route('reportes.reservas') }}"
                class="btn btn-outline-secondary">
                Limpiar filtros
            </a>

            <a href="{{ route('inicio') }}"
                class="btn btn-outline-secondary">
                Volver al inicio
            </a>
        </form>

        @if (request('fecha_inicio') && request('fecha_fin'))
        <p>
            Período: {{ request('fecha_inicio') }}
            al {{ request('fecha_fin') }}
        </p>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Usuario</th>
                        <th>Código</th>
                        <th>Equipo</th>
                        <th>Inicio</th>
                        <th>Fin previsto</th>
                        <th>Estado</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($reservas as $reserva)
                    <tr>
                        <td>{{ $reserva->usuario }}</td>
                        <td>{{ $reserva->codigo }}</td>
                        <td>{{ $reserva->equipo }}</td>
                        <td>{{ $reserva->fecha_inicio }}</td>
                        <td>{{ $reserva->fecha_fin_prevista }}</td>
                        <td>{{ ucfirst($reserva->estado) }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6">
                            No hay reservas para los filtros seleccionados.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $reservas->links('pagination::bootstrap-4') }}
        </div>

    </div>
</body>

</html>