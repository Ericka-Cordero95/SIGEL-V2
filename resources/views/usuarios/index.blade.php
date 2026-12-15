<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios - SIGEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-4">

    <h2 class="mb-4">Usuarios</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <div class="d-flex flex-wrap gap-2 mb-4">

        <a href="{{ route('usuarios.create') }}"
           class="btn btn-primary">
            Registrar usuario
        </a>

        <a href="{{ route('inicio') }}"
           class="btn btn-outline-secondary">
            ← Volver al inicio
        </a>

    </div>

    <form action="{{ route('usuarios.index') }}"
          method="GET" class="row g-2 mb-4">

        <div class="col-md-5">
            <label for="buscar" class="form-label">
                Buscar usuario
            </label>

            <input type="text"
                   id="buscar"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar por nombre o correo"
                   value="{{ $busqueda }}">

            @error('buscar')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="col-md-3">
            <label for="por_pagina" class="form-label">
                Registros por página
            </label>

            <select id="por_pagina"
                    name="por_pagina"
                    class="form-select">

                @foreach([5, 10, 25, 50] as $opcion)
                    <option value="{{ $opcion }}"
                        {{ $cantidad == $opcion ? 'selected' : '' }}>
                        {{ $opcion }}
                    </option>
                @endforeach

            </select>
        </div>

        <div class="col-auto align-self-end">

            <button type="submit" class="btn btn-primary">
                Buscar / Aplicar
            </button>

            <a href="{{ route('usuarios.index') }}"
               class="btn btn-outline-secondary">
                Limpiar
            </a>

        </div>

    </form>

    <div class="table-responsive">

        <table class="table table-bordered table-striped table-hover align-middle">

            <thead class="table-light">
                <tr>
                    <th>Nombre</th>
                    <th>Correo</th>
                    <th>Rol</th>
                    <th>Acciones</th>
                </tr>
            </thead>

            <tbody>

                @forelse($usuarios as $usuario)

                    <tr>
                        <td>{{ $usuario->name }}</td>
                        <td>{{ $usuario->email }}</td>
                        <td>{{ ucfirst($usuario->rol) }}</td>

                        <td>

                            <a href="{{ route('usuarios.edit', $usuario) }}"
                               class="btn btn-warning btn-sm">
                                Editar
                            </a>

                            @if($usuario->id !== auth()->id())

                                <form action="{{ route('usuarios.destroy', $usuario) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('¿Desea eliminar este usuario?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="btn btn-danger btn-sm">
                                        Eliminar
                                    </button>

                                </form>

                            @endif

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

    <div class="mt-3 mb-4">
        {{ $usuarios->links('pagination::bootstrap-5') }}
    </div>

</body>

</html>