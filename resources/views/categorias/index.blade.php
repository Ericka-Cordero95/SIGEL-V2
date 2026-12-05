<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Categorías - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <h1>Listado de categorías</h1>
    @auth
    <p>Sesión iniciada como: {{ auth()->user()->name }}</p>

    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-outline-secondary btn-sm">
            Cerrar sesión
        </button>
    </form>
    @endauth
    @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
    @endif
    @if (session('error'))
    <p style="color: red;">{{ session('error') }}</p>
    @endif

    <p>
        <a href="{{ route('categorias.create') }}">
            Registrar nueva categoría
        </a>
    </p>

    <table border="1" cellpadding="8">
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
                    <a href="{{ route('categorias.edit', $categoria->id) }}"
                        class="btn btn-outline-secondary btn-sm">
                        Editar
                    </a>
                    <form action="{{ route('categorias.destroy', $categoria->id) }}"
                        method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="btn btn-outline-secondary btn-sm"
                            onclick="return confirm('¿Seguro que desea eliminar esta categoría?')">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="4">No hay categorías registradas.</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>