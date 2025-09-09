@extends('layouts.mainI')

@section('contentN')
<section id="novedades-aprendices-section" class="content-section" aria-labelledby="novedades-aprendices-heading">
  <h2 id="novedades-aprendices-heading">Novedades de Aprendices</h2>

  <div class="filter-controls">
    <div class="form-group flex-item">
      <label for="novedadesFicha">Filtrar por Ficha:</label>
      <select id="novedadesFicha" aria-label="Filtrar novedades por ficha">
        <option value="">Todas las fichas</option>
        @foreach($fichas as $ficha)
        <option value="{{ $ficha->id_ficha }}">{{ $ficha->numeroFicha }}</option>
        @endforeach
      </select>
    </div>
    <div class="form-group flex-item">
      <label for="novedadesCompetencia">Filtrar por Competencia:</label>
      <select id="novedadesCompetencia" aria-label="Filtrar novedades por competencia">
        <option value="">Todas las competencias</option>
        @foreach($competencias as $competencia)
        <option value="{{ $competencia->id_competencia }}">{{ $competencia->nombre_competencia }}</option>
        @endforeach
      </select>
    </div>
    <button class="btn primary-btn" id="aplicarFiltroNovedadesBtn">Aplicar Filtro</button>
  </div>

  <div class="table-responsive">
    <table id="novedadesAprendicesTable">
      <caption class="sr-only">Lista de novedades de aprendices pendientes de revisión</caption>
      <thead>
        <tr>
          <th scope="col">Ficha</th>
          <th scope="col">Aprendiz</th>
          <th scope="col">Cédula</th>
          <th scope="col">Fecha Solicitud</th>
          <th scope="col">Fecha Inasistencia</th>
          <th scope="col">Competencia</th>
          <th scope="col">Motivo</th>
          <th scope="col">Evidencia</th>
          <th scope="col">Estado Actual</th>
          <th scope="col">Acción</th>
          <th scope="col">Observaciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($novedades as $novedad)
        <tr data-id="{{ $novedad->id_justificacion }}" data-asistencia-id="{{ $novedad->id_asistencia_ambiente }}">
          <td>{{ $novedad->numeroFicha }}</td>
          <td>{{ $novedad->nombre }} {{ $novedad->apellido }}</td>
          <td>{{ $novedad->cedula }}</td>
          <td>{{ \Carbon\Carbon::parse($novedad->fecha_solicitud)->format('d/m/Y') }}</td>
          <td>{{ \Carbon\Carbon::parse($novedad->fecha_inasistencia)->format('d/m/Y') }}</td>
          <td>{{ $novedad->nombre_competencia }}</td>
          <td>{{ $novedad->motivo }}</td>
          <td>
            @if($novedad->soporte)
            <a href="{{ asset('storage/soportes/' . $novedad->soporte) }}" target="_blank" class="btn-link">Ver Evidencia</a>
            @else
            <span class="text-muted">Sin evidencia</span>
            @endif
          </td>
          <td class="estado-actual">{{ $novedad->estado_asistencia }}</td>
          <td>
            <select class="accion-solicitud" aria-label="Aceptar o rechazar solicitud" 
                    data-id="{{ $novedad->id_justificacion }}" 
                    data-asistencia-id="{{ $novedad->id_asistencia_ambiente }}">
              <option value="">Seleccionar</option>
              <option value="Aceptar">Aceptar</option>
              <option value="Rechazar">Rechazar</option>
            </select>
          </td>
          <td>
            <textarea class="observaciones-decision" rows="2" placeholder="Motivo de aceptación o rechazo" 
                      aria-label="Escriba las observaciones o justificación de la decisión"></textarea>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" class="text-center">No hay novedades pendientes de revisión</td>
        </tr>
        @endforelse
      </tbody>
    </table>
  </div>
</section>
@endsection

@push('scripts')
<script>
$(document).ready(function() {
    // Actualizar contador de notificaciones
    $('#novedadesNotificationCount').text({{ $novedadesCount }});
    
    // Aplicar filtros
    $('#aplicarFiltroNovedadesBtn').click(function() {
        aplicarFiltros();
    });
    
    // Procesar cambio en selección de acción
    $('.accion-solicitud').change(function() {
        const justificacionId = $(this).data('id');
        const asistenciaId = $(this).data('asistencia-id');
        const accion = $(this).val();
        const observaciones = $(this).closest('tr').find('.observaciones-decision').val();
        
        if (accion) {
            procesarDecision(justificacionId, asistenciaId, accion, observaciones);
        }
    });
    
    function aplicarFiltros() {
        const ficha = $('#novedadesFicha').val();
        const competencia = $('#novedadesCompetencia').val();
        
        $.ajax({
            url: '{{ route("instructor.filtrarNovedades") }}',
            method: 'GET',
            data: {
                ficha: ficha,
                competencia: competencia
            },
            success: function(response) {
                actualizarTabla(response);
            },
            error: function(xhr) {
                alert('Error al aplicar filtros: ' + xhr.responseText);
            }
        });
    }
    
    function actualizarTabla(novedades) {
        const tbody = $('#novedadesAprendicesTable tbody');
        tbody.empty();
        
        if (novedades.length === 0) {
            tbody.append('<tr><td colspan="11" class="text-center">No se encontraron novedades con los filtros aplicados</td></tr>');
            return;
        }
        
        novedades.forEach(function(novedad) {
            const row = `
                <tr data-id="${novedad.id_justificacion}" data-asistencia-id="${novedad.id_asistencia_ambiente}">
                    <td>${novedad.numeroFicha}</td>
                    <td>${novedad.nombre} ${novedad.apellido}</td>
                    <td>${novedad.cedula}</td>
                    <td>${new Date(novedad.fecha_solicitud).toLocaleDateString()}</td>
                    <td>${new Date(novedad.fecha_inasistencia).toLocaleDateString()}</td>
                    <td>${novedad.nombre_competencia}</td>
                    <td>${novedad.motivo}</td>
                    <td>
                        ${novedad.soporte ? 
                            `<a href="{{ asset('storage/soportes/') }}/${novedad.soporte}" target="_blank" class="btn-link">Ver Evidencia</a>` : 
                            `<span class="text-muted">Sin evidencia</span>`
                        }
                    </td>
                    <td class="estado-actual">${novedad.estado_asistencia}</td>
                    <td>
                        <select class="accion-solicitud" aria-label="Aceptar o rechazar solicitud" 
                                data-id="${novedad.id_justificacion}" 
                                data-asistencia-id="${novedad.id_asistencia_ambiente}">
                            <option value="">Seleccionar</option>
                            <option value="Aceptar">Aceptar</option>
                            <option value="Rechazar">Rechazar</option>
                        </select>
                    </td>
                    <td>
                        <textarea class="observaciones-decision" rows="2" placeholder="Motivo de aceptación o rechazo" 
                                  aria-label="Escriba las observaciones o justificación de la decisión"></textarea>
                    </td>
                </tr>
            `;
            tbody.append(row);
        });
        
        // Re-asignar eventos
        $('.accion-solicitud').change(function() {
            const justificacionId = $(this).data('id');
            const asistenciaId = $(this).data('asistencia-id');
            const accion = $(this).val();
            const observaciones = $(this).closest('tr').find('.observaciones-decision').val();
            
            if (accion) {
                procesarDecision(justificacionId, asistenciaId, accion, observaciones);
            }
        });
    }
    
    function procesarDecision(justificacionId, asistenciaId, accion, observaciones) {
        $.ajax({
            url: '{{ route("instructor.procesarNovedad") }}',
            method: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                id_justificacion: justificacionId,
                id_asistencia_ambiente: asistenciaId,
                accion: accion,
                observaciones: observaciones
            },
            success: function(response) {
                if (response.success) {
                    alert(response.message);
                    // Actualizar el estado en la tabla
                    $(`tr[data-id="${justificacionId}"]`).find('.estado-actual').text(response.nuevo_estado);
                    // Eliminar la fila después de 2 segundos
                    setTimeout(() => {
                        $(`tr[data-id="${justificacionId}"]`).remove();
                        // Actualizar contador
                        const currentCount = parseInt($('#novedadesNotificationCount').text());
                        $('#novedadesNotificationCount').text(currentCount - 1);
                    }, 2000);
                } else {
                    alert('Error: ' + response.message);
                }
            },
            error: function(xhr) {
                alert('Error al procesar la solicitud: ' + xhr.responseText);
            }
        });
    }
});
</script>
@endpush