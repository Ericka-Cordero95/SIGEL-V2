<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Equipos de mayor uso - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Equipos de mayor uso</h1>

        @if ($errors->any())
        <div class="alert alert-danger d-print-none">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        @endif

        <form action="{{ route('reportes.equipos') }}"
            method="GET"
            class="mb-3 d-print-none">

            <div class="form-row">
                <div class="form-group col-md-5">
                    <label for="fecha_inicio">Fecha de inicio</label>

                    <input type="date"
                        name="fecha_inicio"
                        id="fecha_inicio"
                        class="form-control"
                        value="{{ request('fecha_inicio') }}">
                </div>

                <div class="form-group col-md-5">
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

            <a href="{{ route('reportes.equipos') }}"
                class="btn btn-outline-secondary">
                Limpiar filtros
            </a>

            <a href="{{ route('inicio') }}"
                class="btn btn-outline-secondary">
                Volver al inicio
            </a>
        </form>

        <div class="mb-3 d-print-none">

            <a href="{{ route('reportes.equipos.csv', [
                'fecha_inicio' => request('fecha_inicio'),
                'fecha_fin' => request('fecha_fin')
            ]) }}" class="btn btn-outline-secondary">
                Descargar CSV
            </a>

            <button type="button"
                class="btn btn-outline-secondary"
                onclick="window.print()">
                Imprimir
            </button>

        </div>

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
                        <th>Código</th>
                        <th>Equipo</th>
                        <th>Total de préstamos</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($equipos as $equipo)
                    <tr>
                        <td>{{ $equipo->codigo }}</td>
                        <td>{{ $equipo->nombre }}</td>
                        <td>{{ $equipo->total_prestamos }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="3">
                            No hay préstamos para el período seleccionado.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3 d-print-none">
            {{ $equipos->links() }}
        </div>

    </div>
</body>

</html>