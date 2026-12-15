<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Proveedores - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Listado de proveedores</h1>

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

            <a href="{{ route('proveedores.create') }}"
                class="btn btn-outline-secondary">
                Registrar proveedor
            </a>

            @endif

            <a href="{{ route('inicio') }}"
                class="btn btn-outline-secondary">
                Volver al inicio
            </a>

        </div>

        <form method="GET"
            action="{{ route('proveedores.index') }}"
            class="mb-3">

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
                        <th>Teléfono</th>
                        <th>Información general</th>

                        @if (auth()->user()->rol === 'administrador')
                        <th>Acciones</th>
                        @endif
                    </tr>
                </thead>

                <tbody>

                    @forelse ($proveedores as $proveedor)

                    <tr>
                        <td>{{ $proveedor->nombre }}</td>
                        <td>{{ $proveedor->correo ?? '-' }}</td>
                        <td>{{ $proveedor->telefono ?? '-' }}</td>
                        <td>{{ $proveedor->informacion_general ?? '-' }}</td>

                        @if (auth()->user()->rol === 'administrador')

                        <td>

                            <div class="d-flex align-items-center">

                                <a href="{{ route('proveedores.edit', $proveedor) }}"
                                    class="btn btn-outline-secondary btn-sm mr-2">
                                    Editar
                                </a>

                                <form action="{{ route('proveedores.destroy', $proveedor) }}"
                                    method="POST"
                                    onsubmit="return confirm('¿Desea eliminar este proveedor?');">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                        class="btn btn-outline-danger btn-sm">
                                        Eliminar
                                    </button>

                                </form>

                            </div>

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

        </div>

        <div class="mt-3">
            {{ $proveedores->links('pagination::bootstrap-4') }}
        </div>

    </div>
</body>

</html>