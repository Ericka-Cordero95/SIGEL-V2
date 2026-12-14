<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Equipos - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <h1>Listado de equipos</h1>

    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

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
    <form method="GET" action="{{ route('equipos.index') }}" class="mb-3">
        <input type="hidden" name="buscar" value="{{ $busqueda }}">

        <label for="por_pagina">Registros por página:</label>

        <select name="por_pagina"
            id="por_pagina"
            class="form-control d-inline-block w-auto"
            onchange="this.form.submit()">

            @foreach ([5, 10, 25, 50] as $opcion)
            <option value="{{ $opcion }}"
                {{ $cantidad == $opcion ? 'selected' : '' }}>
                {{ $opcion }}
            </option>
            @endforeach

        </select>
    </form>
    @if ($recientes->isNotEmpty())
    <div class="mb-3">
        <h5>Equipos consultados recientemente</h5>

        @foreach ($recientes as $reciente)
        <a href="{{ route('equipos.index', ['consultar' => $reciente->id]) }}"
            class="btn btn-outline-primary btn-sm mr-1 mb-1">
            {{ $reciente->codigo }} - {{ $reciente->nombre }}
        </a>
        @endforeach
    </div>
    @endif

    <table border="1" cellpadding="8">
        <thead>
            <tr>
                <th>ID</th>
                <th>Código</th>
                <th>Nombre</th>
                <th>Categoría</th>
                <th>Estado</th>
                <th>Imágenes</th>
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
                    @forelse ($equipo->imagenes as $imagen)
                    <a href="{{ route('equipos.imagenes.show', [$equipo->id, $imagen->id]) }}"
                        target="_blank" rel="noopener noreferrer">

                        <img
                            src="{{ route('equipos.imagenes.show', [$equipo->id, $imagen->id]) }}"
                            alt="Imagen del equipo {{ $equipo->nombre }}"
                            class="img-thumbnail"
                            loading="lazy"
                            style="width: 70px; height: 60px; object-fit: contain;">
                    </a>
                    @empty
                    <span class="text-muted">Sin imágenes</span>
                    @endforelse
                </td>

                <td>
                    <a href="{{ route('equipos.index', ['consultar' => $equipo->id]) }}"
                        class="btn btn-outline-primary btn-sm">
                        Consultar
                    </a>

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
                    @endif
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7">No hay equipos registrados.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="mt-3">
        {{ $equipos->links('pagination::bootstrap-4') }}
    </div>
</body>

</html>