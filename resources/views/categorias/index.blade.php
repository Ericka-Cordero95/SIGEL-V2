<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Categorías - SIGEL</title>
</head>

<body>
    <h1>Listado de categorías</h1>
    @if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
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
                    <a href="{{ route('categorias.edit', $categoria->id) }}">
                        Editar
                    </a>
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