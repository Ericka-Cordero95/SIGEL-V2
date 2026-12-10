<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inicio - SIGEL v2</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">

        <div class="mb-5">
            <h1>SIGEL v2</h1>

            <p class="text-muted">
                Sistema de Gestión de Equipos y Laboratorios
            </p>

            <p>
                Sesión iniciada como:
                <strong>{{ auth()->user()->name }}</strong>
            </p>
        </div>

        <div class="row">

            <div class="col-md-6 mb-4">
                <a href="{{ route('categorias.index') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Categorías
                </a>
            </div>

            <div class="col-md-6 mb-4">
                <a href="{{ route('equipos.index') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Equipos
                </a>
            </div>

            <div class="col-md-6 mb-4">
                <a href="{{ route('prestamos.index') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Préstamos
                </a>
            </div>

            <div class="col-md-6 mb-4">
                <a href="{{ route('calendario.index') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Calendario
                </a>
            </div>

            @if (in_array(auth()->user()->rol, ['administrador', 'operador'], true))
            <div class="col-md-6 mb-4">
                <a href="{{ route('proveedores.index') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Proveedores
                </a>
            </div>
            @endif

            @if (auth()->user()->rol === 'administrador')

            <div class="col-md-6 mb-4">
                <a href="{{ route('usuarios.index') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Usuarios
                </a>
            </div>

            <div class="col-md-6 mb-4">
                <a href="{{ route('reportes.equipos') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Equipos de mayor uso
                </a>
            </div>

            <div class="col-md-6 mb-4">
                <a href="{{ route('reportes.reservas') }}"
                    class="btn btn-outline-dark btn-lg btn-block py-5">
                    Dispositivos reservados por usuario
                </a>
            </div>

            @endif

        </div>

        <div class="mt-4 text-right">
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit" class="btn btn-outline-danger">
                    Cerrar sesión
                </button>
            </form>
        </div>

    </div>
</body>

</html>