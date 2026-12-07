<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Proveedores - SIGEL</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-4">

    <h2>Proveedores</h2>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @if(auth()->user()->rol === 'administrador')
        <a href="{{ route('proveedores.create') }}" class="btn btn-primary mb-3">
            Registrar proveedor
        </a>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Nombre</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Información general</th>

                @if(auth()->user()->rol === 'administrador')
                    <th>Acciones</th>
                @endif
            </tr>
        </thead>
        <tbody>
            @forelse($proveedores as $proveedor)
                <tr>
                    <td>{{ $proveedor->nombre }}</td>
                    <td>{{ $proveedor->correo ?? '-' }}</td>
                    <td>{{ $proveedor->telefono ?? '-' }}</td>
                    <td>{{ $proveedor->informacion_general ?? '-' }}</td>

                    @if(auth()->user()->rol === 'administrador')
                        <td>
                            <a href="{{ route('proveedores.edit', $proveedor) }}"
                               class="btn btn-outline-secondary btn-sm">
                                Editar
                            </a>

                            <form action="{{ route('proveedores.destroy', $proveedor) }}"
                                  method="POST"
                                  class="d-inline"
                                  onsubmit="return confirm('¿Desea eliminar este proveedor?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="btn btn-outline-secondary btn-sm">
                                    Eliminar
                                </button>
                            </form>
                        </td>
                    @endif
                </tr>
            @empty
                <tr>
                    <td colspan="{{ auth()->user()->rol === 'administrador' ? 5 : 4 }}"
                        class="text-center">
                        No hay proveedores registrados.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>

</body>
</html>
