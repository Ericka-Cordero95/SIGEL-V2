<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Préstamos - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1>Listado de préstamos</h1>

        @if (session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
        @endif

        @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
        @endif

        <div class="mb-3">
            <a href="{{ route('prestamos.create') }}"
                class="btn btn-outline-secondary">
                Registrar préstamo
            </a>

            <a href="{{ route('calendario.index') }}"
                class="btn btn-outline-secondary">
                Calendario de disponibilidad
            </a>

            <a href="{{ route('inicio') }}"
                class="btn btn-outline-secondary">
                Volver al inicio
            </a>
        </div>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Usuario</th>
                    <th>Equipos</th>
                    <th>Fecha de inicio</th>
                    <th>Devolución prevista</th>
                    <th>Estado</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($prestamos as $prestamo)
                <tr>
                    <td>{{ $prestamo->id }}</td>
                    <td>{{ $prestamo->usuario?->name ?? 'Usuario no disponible' }}</td>
                    <td>
                        @forelse ($prestamo->equipos as $equipo)
                        <div>{{ $equipo->codigo }} - {{ $equipo->nombre }}</div>
                        @empty
                        Equipo no disponible
                        @endforelse
                    </td>
                    <td>{{ $prestamo->fecha_inicio->format('d/m/Y') }}</td>
                    <td>{{ $prestamo->fecha_fin_prevista->format('d/m/Y') }}</td>
                    <td>{{ $prestamo->estado }}</td>
                    <td>
                        @if (in_array(auth()->user()->rol, ['administrador', 'operador'], true))

                        @if ($prestamo->estado === 'solicitado')
                        <form action="{{ route('prestamos.aprobar', $prestamo->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Aprobar</button>
                        </form>
                        @endif

                        @if ($prestamo->estado === 'aprobado')
                        <form action="{{ route('prestamos.entregar', $prestamo->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Entregar</button>
                        </form>
                        @endif

                        @if ($prestamo->estado === 'entregado')
                        <form action="{{ route('prestamos.devolver', $prestamo->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Registrar devolución</button>
                        </form>
                        @endif

                        @if (in_array($prestamo->estado, ['solicitado', 'aprobado'], true))
                        <form action="{{ route('prestamos.cancelar', $prestamo->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-outline-secondary btn-sm">Cancelar</button>
                        </form>
                        @endif

                        @else
                        —
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7">
                        No hay préstamos registrados.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</body>

</html>