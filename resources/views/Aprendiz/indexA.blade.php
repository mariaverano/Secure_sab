@extends('layouts.main')

@section('content')
<section id="asistencia-section" class="content-section active-section" aria-labelledby="asistencia-heading">
    <h2 id="asistencia-heading">Consulta de Asistencia</h2>
    <form action="{{ route('consultarAsistencia') }}" method="GET">
        <div class="filter-controls">
            <div class="filter-group">
                <label for="nombreCompetencia">Nombre Competencia:</label>
                <input type="text" id="nombreCompetencia" name="competencia" placeholder="Ej. Desarrollo Web" aria-label="Nombre de la competencia" value="{{ request()->query('competencia') }}" />
            </div>
            <div class="filter-group">
                <label for="fechaAsistencia">Fecha:</label>
                <input type="date" id="fechaAsistencia" name="fecha" aria-label="Fecha de asistencia" value="{{ request()->query('fecha') }}" />
            </div>
            <button type="submit" class="btn primary-btn">Aplicar Filtro</button>
        </div>
    </form>

    <div class="table-container" role="region" aria-labelledby="asistencia-table-caption">
        <table id="asistenciaTable">
            <caption id="asistencia-table-caption" class="sr-only">Tabla de Asistencia del Aprendiz</caption>
            <thead>
                <tr>
                    <th scope="col">Fecha</th>
                    <th scope="col">Competencia</th>
                    <th scope="col">Instructor</th>
                    <th scope="col">Estado</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($asistencias as $asistencia)
                <tr>
                    <td>{{ $asistencia->fecha }}</td>
                    <td>
                        @if ($asistencia->competencia)
                            {{ $asistencia->competencia->nombre_competencia }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>
                        @if ($asistencia->instructor)
                            {{ $asistencia->instructor->nombre }}
                        @else
                            N/A
                        @endif
                    </td>
                    <td>{{ $asistencia->estado_asistencia }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">No se encontraron registros de asistencia.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>
@endsection