<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calendario de disponibilidad - SIGEL</title>
    <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>

<body>
    <div class="container mt-4">

        <h1>Calendario de disponibilidad</h1>

        <p>
            Semana del {{ $inicio->format('d/m/Y') }}
            al {{ $fin->format('d/m/Y') }}
        </p>

        <div class="mb-3">
            <a href="{{ route('calendario.index', [
                'semana' => $inicio->copy()->subWeek()->toDateString(),
                'equipo_id' => request('equipo_id')
            ]) }}" class="btn btn-outline-secondary">
                Semana anterior
            </a>

            <a href="{{ route('calendario.index', [
                'semana' => $inicio->copy()->addWeek()->toDateString(),
                'equipo_id' => request('equipo_id')
            ]) }}" class="btn btn-outline-secondary">
                Semana siguiente
            </a>
        </div>

        <form action="{{ route('calendario.index') }}" method="GET" class="mb-4">

            <input type="hidden"
                name="semana"
                value="{{ $inicio->toDateString() }}">

            <div class="form-group">
                <label for="equipo_id">Filtrar por equipo</label>

                <select name="equipo_id"
                    id="equipo_id"
                    class="form-control">

                    <option value="">Todos los equipos</option>

                    @foreach ($todosEquipos as $equipo)
                    <option value="{{ $equipo->id }}"
                        @selected(request('equipo_id')==$equipo->id)>
                        {{ $equipo->codigo }} - {{ $equipo->nombre }}
                    </option>
                    @endforeach

                </select>
            </div>

            <button type="submit" class="btn btn-outline-secondary">
                Aplicar filtro
            </button>

            <a href="{{ route('calendario.index') }}"
                class="btn btn-outline-secondary">
                Limpiar filtros
            </a>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered text-center">

                <thead>
                    <tr>
                        <th>Equipo</th>

                        @foreach ($dias as $dia)
                        <th>
                            {{ ucfirst($dia->locale('es')->translatedFormat('l')) }}
                            <div>
                                {{ $dia->format('d/m') }}
                            </div>
                        </th>
                        @endforeach
                    </tr>
                </thead>

                <tbody>
                    @forelse ($equipos as $equipo)
                    <tr>
                        <td class="text-left">
                            <strong>{{ $equipo->nombre }}</strong>
                            <div class="text-muted">
                                {{ $equipo->codigo }}
                            </div>
                        </td>

                        @foreach ($dias as $dia)
                        @php
                        $fecha = $dia->toDateString();
                        $ocupado = $ocupacion[$equipo->id][$fecha] ?? true;
                        @endphp

                        <td>
                            @if ($dia->lt(today()))
                            <span class="text-muted">
                                Fecha pasada
                            </span>
                            @elseif ($ocupado)
                            <span class="text-danger">
                                Ocupado
                            </span>
                            @else
                            <a href="{{ route('prestamos.create', [
                                            'equipo_id' => $equipo->id,
                                            'fecha_inicio' => $fecha,
                                            'origen' => 'calendario',
                                            'semana' => $inicio->toDateString()
                                        ]) }}" class="btn btn-outline-success btn-sm">
                                Disponible
                            </a>
                            @endif
                        </td>
                        @endforeach
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8">
                            No hay equipos para mostrar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        <a href="{{ route('inicio') }}"
            class="btn btn-outline-secondary mt-3">
            Volver al inicio
        </a>

    </div>
</body>

</html>