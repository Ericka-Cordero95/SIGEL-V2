<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Categorías - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Listado de categorías</h1>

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
            @if (auth()->user()->rol === 'administrador')
            <a href="{{ route('categorias.create') }}"
                class="btn btn-outline-secondary">
                Registrar categoría
            </a>
            @endif

            <a href="{{ route('inicio') }}"
                class="btn btn-outline-secondary">
                Volver al inicio
            </a>
        </div>

        <form method="GET" action="{{ route('categorias.index') }}" class="mb-3">
            <div class="form-inline">
                <input
                    type="text"
                    name="buscar"
                    class="form-control mr-2"
                    placeholder="Buscar categoría por nombre"
                    value="{{ $busqueda }}">

                <button type="submit" class="btn btn-primary mr-2">
                    Buscar
                </button>

                <a href="{{ route('categorias.index') }}"
                    class="btn btn-outline-secondary">
                    Limpiar
                </a>
            </div>
        </form>

        <form method="GET" action="{{ route('categorias.index') }}" class="mb-3">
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

        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Días máximos</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($categorias as $categoria)
                    <tr>
                        <td>{{ $categoria->id }}</td>
                        <td>{{ $categoria->nombre }}</td>
                        <td>{{ $categoria->dias_max_prestamo }}</td>
                        <td>
                            @if (auth()->user()->rol === 'administrador')
                            <div class="d-flex align-items-center">
                                <a href="{{ route('categorias.edit', $categoria->id) }}"
                                    class="btn btn-outline-secondary btn-sm mr-2">
                                    Editar
                                </a>

                                <form action="{{ route('categorias.destroy', $categoria->id) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Seguro que desea eliminar esta categoría?');">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-outline-danger btn-sm">
                                        Eliminar
                                    </button>
                                </form>
                            </div>
                            @else
                            —
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4">
                            No hay categorías registradas.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-3">
            {{ $categorias->links() }}
        </div>

    </div>
</body>

</html>