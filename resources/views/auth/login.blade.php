<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-5">

        <h1>Iniciar sesión</h1>

        @if ($errors->any())
        <p style="color: red;">{{ $errors->first() }}</p>
        @endif

        <form action="{{ route('login.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label for="email">Correo electrónico</label>

                <input type="email" name="email" id="email"
                    class="form-control"
                    value="{{ old('email') }}" required>
            </div>

            <div class="form-group">
                <label for="password">Contraseña</label>

                <input type="password" name="password" id="password"
                    class="form-control" required>
            </div>

            <div class="form-group">
                <input type="checkbox" name="remember" id="remember">

                <label for="remember">Recordarme</label>
            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Iniciar sesión
            </button>

        </form>

    </div>
</body>

</html>