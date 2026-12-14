@props(['equipos', 'dias', 'ocupacion', 'inicio'])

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
                <td colspan="{{ count($dias) + 1 }}">
                    No hay equipos para mostrar.
                </td>
            </tr>
            @endforelse
        </tbody>

    </table>
</div>