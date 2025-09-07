@extends('layouts.main')

@section('content')
<section id="estado-justificaciones-section" class="content-section" aria-labelledby="estado-justificaciones-heading">
  <h2 id="estado-justificaciones-heading">Estado de Justificaciones</h2>

  {{-- Filtros --}}
  <div class="filtros-container">
    <form action="{{ route('estadoJustificaciones') }}" method="GET" class="filtros-form">
      
      <div class="form-group filtro-group">
        <label for="competencia">Filtrar por Competencia:</label>
        <input type="text" id="competencia" name="competencia" 
               placeholder="Ej: Base De Datos"
               value="{{ old('competencia', $competencia ?? '') }}">
      </div>

      <div class="form-group filtro-group">
        <label for="fecha">Filtrar por Fecha (YYYY-MM-DD):</label>
        <input type="date" id="fecha" name="fecha" 
               value="{{ old('fecha', $fecha ?? '') }}">
      </div>

      <div class="form-group filtro-actions">
        <button type="submit" class="btn primary-btn">Aplicar Filtro</button>
        <a href="{{ route('estadoJustificaciones') }}" class="btn secondary-btn">Limpiar Filtros</a>
      </div>
    </form>
  </div>

  {{-- Tabla de justificaciones --}}
  <div class="table-responsive">
    <table id="historialJustificacionesTable">
      <caption id="historial-justificaciones-table-caption" class="sr-only">Tabla de Historial de Justificaciones</caption>
      <thead>
        <tr>
          <th scope="col">Fecha Solicitud</th>
          <th scope="col">Fecha Inasistencia</th>
          <th scope="col">Competencia</th>
          <th scope="col">Motivo</th>
          <th scope="col">Estado</th>
          <th scope="col">Evidencia</th>
        </tr>
      </thead>
      <tbody>
        @if ($justificaciones->count() > 0)
          @foreach ($justificaciones as $justificacion)
          <tr>
            <td>{{ \Carbon\Carbon::parse($justificacion->fecha_solicitud)->format('d/m/Y') }}</td>
            <td>{{ \Carbon\Carbon::parse($justificacion->fecha_inasistencia)->format('d/m/Y') }}</td>
            <td>{{ $justificacion->nombre_competencia }}</td>
            <td>{{ Str::limit($justificacion->motivo, 50) }}</td>
            <td>
              <span class="estado-badge estado-{{ Str::slug($justificacion->estado) }}">
                {{ $justificacion->estado }}
              </span>
            </td>
            <td>
              @if ($justificacion->soporte)
                <a href="{{ route('descargarEvidencia', basename($justificacion->soporte)) }}" 
                   class="btn-download" title="Descargar evidencia">
                  📄 Descargar
                </a>
              @else
                Sin evidencia
              @endif
            </td>
          </tr>
          @endforeach
        @else
          <tr>
            <td colspan="6" style="text-align: center;">No hay justificaciones registradas.</td>
          </tr>
        @endif
      </tbody>
    </table>
  </div>
</section>

<style>


.filtros-form {
  display: flex;
  flex-wrap: wrap;
  gap: 20px;
  align-items: end;
}

.filtro-group {
  flex: 1;
  min-width: 200px;
}

.filtro-group label {
  display: block;
  margin-bottom: 5px;
  font-weight: bold;
  color: #555;
}

.filtro-group input {
  width: 100%;
  padding: 10px;
  border: 1px solid #ddd;
  border-radius: 4px;
  font-size: 14px;
}

.filtro-actions {
  display: flex;
  gap: 10px;
}

.btn {
  padding: 10px 20px;
  border: none;
  border-radius: 4px;
  cursor: pointer;
  text-decoration: none;
  font-size: 14px;
  transition: background 0.3s ease;
}

.primary-btn {
  background: #007bff;
  color: white;
}

.primary-btn:hover {
  background: #0056b3;
}

.secondary-btn {
  background: #6c757d;
  color: white;
}

.secondary-btn:hover {
  background: #545b62;
}

.estado-badge {
  padding: 4px 12px;
  border-radius: 20px;
  font-size: 12px;
  font-weight: bold;
  text-transform: uppercase;
}

.estado-aprobado { background-color: #d4edda; color: #155724; }
.estado-rechazado { background-color: #f8d7da; color: #721c24; }
.estado-pendiente { background-color: #fff3cd; color: #856404; }

.btn-download {
  background: #007bff;
  color: white;
  padding: 6px 12px;
  border-radius: 4px;
  text-decoration: none;
  font-size: 12px;
  display: inline-block;
}

.btn-download:hover {
  background: #0056b3;
  color: white;
  text-decoration: none;
}

#historialJustificacionesTable {
  width: 100%;
  border-collapse: collapse;
}

#historialJustificacionesTable th,
#historialJustificacionesTable td {
  padding: 12px;
  text-align: left;
  border-bottom: 1px solid #dee2e6;
}

#historialJustificacionesTable th {
  background: #0672deff;
  font-weight: bold;
}
</style>
@endsection