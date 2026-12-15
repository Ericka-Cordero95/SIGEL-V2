<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Listado de usuarios</h1>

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

            <a href="{{ route('usuarios.create') }}"
                class="btn btn-outline-secondary">
                Registrar usuario
            </a>

            <a href="{{ route('inicio') }}"
                class="btn btn-outline-secondary">
                Volver al inicio
            </a>

        </div>

        <form method="GET"
            action="{{ route('usuarios.index') }}"
            class="mb-3">

            <div class="form-inline">

                <input type="text"
                    name="buscar"
                    id="buscar"
                    class="form-control mr-2"
                    placeholder="Buscar por nombre o correo"
                    aria-label="Buscar usuario"
                    value="{{ $busqueda }}">

                <button type="submit"
                    class="btn btn-primary mr-2">
                    Buscar
                </button>

                <a href="{{ route('usuarios.index') }}"
                    class="btn btn-outline-secondary">
                    Limpiar
                </a>

            </div>

            @error('buscar')
            <div class="text-danger">
                {{ $message }}
            </div>
            @enderror

        </form>

        <form method="GET"
            action="{{ route('usuarios.index') }}"
            class="mb-3">

            <input type="hidden"
                name="buscar"
                value="{{ $busqueda }}">

            <label for="por_pagina">
                Registros por página:
            </label>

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
                        <th>Nombre</th>
                        <th>Correo</th>
                        <th>Rol</th>
                        <th>Acciones</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($usuarios as $usuario)

                    <tr>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ ucfirst($usuario->rol) }}</td>

                        <td>

                            <div class="d-flex align-items-center">

                                <a href="{{ route('usuarios.edit', $usuario) }}"
                                    class="btn btn-outline-secondary btn-sm mr-2">
                                    Editar
                                </a>

                                @if ($usuario->id !== auth()->id())

                                <form action="{{ route('usuarios.destroy', $usuario) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Desea eliminar este usuario?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-outline-danger btn-sm">
                                        Eliminar
                                    </button>

                                </form>

                                @endif

                            </div>

                        </td>
                    </tr>

                    @empty

                    <tr>
                        <td colspan="4" class="text-center">
                            No se encontraron usuarios.
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-3">
            {{ $usuarios->links('pagination::bootstrap-4') }}
        </div>

    </div>
</body>

</html>