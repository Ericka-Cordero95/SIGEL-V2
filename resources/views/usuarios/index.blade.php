<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Usuarios - SIGEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Usuarios</h2>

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

    <a href="{{ route('usuarios.create') }}" class="btn btn-primary mb-3">
        Registrar usuario
    </a>

    <form action="{{ route('usuarios.index') }}"
          method="GET" class="row g-2 mb-3">

        <div class="col-md-6">
            <input type="text"
                   name="buscar"
                   class="form-control"
                   placeholder="Buscar por nombre o correo"
                   value="{{ $busqueda }}">
        </div>

        <div class="col-auto">
            <button type="submit" class="btn btn-primary">
                Buscar
            </button>

            <a href="{{ route('usuarios.index') }}"
               class="btn btn-secondary">
                Limpiar
            </a>
        </div>

    </form>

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
            @forelse($usuarios as $usuario)
                <tr>
                    <td>{{ $usuario->name }}</td>
                    <td>{{ $usuario->email }}</td>
                    <td>{{ ucfirst($usuario->rol) }}</td>
                    <td>
                        <a href="{{ route('usuarios.edit', $usuario) }}"
                           class="btn btn-outline-secondary btn-sm">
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
                                        class="btn btn-outline-danger btn-sm">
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

    <div class="mt-3">
        {{ $usuarios->links('pagination::bootstrap-5') }}
    </div>

</body>
</html>