<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Equipos - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <h1>Listado de equipos</h1>

    @if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <div class="mb-3">
        @if (auth()->user()->rol === 'administrador')
        <a href="{{ route('equipos.create') }}"
            class="btn btn-outline-secondary">
            Registrar equipo
        </a>
        @endif

        <a href="{{ route('inicio') }}"
            class="btn btn-outline-secondary">
            Volver al inicio
        </a>
    </div>

    <form method="GET" action="{{ route('equipos.index') }}" class="mb-3">
        <div class="form-inline">
            <input
                type="text"
                name="buscar"
                class="form-control mr-2"
                placeholder="Buscar por código o nombre"
                value="{{ $busqueda }}">

            <button type="submit" class="btn btn-primary mr-2">
                Buscar
            </button>

            <a href="{{ route('equipos.index') }}"
                class="btn btn-outline-secondary">
                Limpiar
            </a>
        </div>
    </form>

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($equipos as $equipo)
            <tr>
                <td>{{ $equipo->id }}</td>
                <td>{{ $equipo->codigo }}</td>
                <td>{{ $equipo->nombre }}</td>
                <td>{{ $equipo->categoria?->nombre ?? 'Categoría no disponible' }}</td>
                <td>{{ $equipo->estado }}</td>
                <td>
                    @if (auth()->user()->rol === 'administrador')
                    <a href="{{ route('equipos.edit', $equipo->id) }}"
                        class="btn btn-outline-secondary btn-sm">
                        Editar
                    </a>

                    <form action="{{ route('equipos.destroy', $equipo->id) }}"
                        method="POST"
                        style="display: inline;"
                        onsubmit="return confirm('¿Está seguro de eliminar este equipo?');">
                        @csrf
                        @method('DELETE')

                        <button type="submit"
                            class="btn btn-outline-danger btn-sm">
                            Eliminar
                        </button>
                    </form>
                    @else
                    —
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6">No hay equipos registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">
        {{ $equipos->links() }}
    </div>
</body>

</html>