@extends('layouts.mainI')

@section('contentI')

<section id="gestionar-asistencias-section" class="content-section active-section" aria-labelledby="gestionar-asistencias-heading">
  <h2 id="gestionar-asistencias-heading">Gestionar Asistencias</h2>
  
  <!-- Filtros -->
  <div class="filtros-fichas" id="filtros-fichas">
    <form method="GET" action="{{ route('instructor.gestionarAsistencias') }}">
      <div class="input-group">
        <label for="input-ficha">Ficha:</label>
        <input 
          type="text" 
          id="input-ficha" 
          name="ficha"
          value="{{ $fichaFilter ?? '' }}"
          placeholder="Ej: 2567844"
          aria-label="Buscar por número de ficha"
        >
      </div>
      
      <div class="input-group">
        <label for="select-jornada">Jornada:</label>
        <select id="select-jornada" name="jornada" aria-label="Filtrar por jornada">
          <option value="">Todas</option>
          @foreach($jornadas as $jornada)
            <option value="{{ $jornada->nombre_jornada }}" 
              {{ ($jornadaFilter ?? '') == $jornada->nombre_jornada ? 'selected' : '' }}>
              {{ $jornada->nombre_jornada }}
            </option>
          @endforeach
        </select>
      </div>

      <button type="submit" class="btn btn-buscar">Buscar</button>
      <button type="button" onclick="window.location='{{ route('instructor.gestionarAsistencias') }}'" 
              class="btn btn-limpiar">Limpiar</button>
    </form>
  </div>

  <!-- Grid de Fichas -->
  <div class="fichas-grid" id="fichas-grid">
    @foreach($fichas as $ficha)
      <div class="ficha-card {{ $loop->iteration % 3 == 0 ? 'verde-oscuro' : ($loop->iteration % 2 == 0 ? 'verde-medio' : 'verde-claro') }}"
           onclick="cargarAprendices({{ $ficha->id_ficha }}, '{{ $ficha->numeroFicha }}')">
        <div class="ficha-content">
          <h3>Ficha {{ $ficha->numeroFicha }}</h3>
          <p><strong>Programa:</strong> {{ $ficha->programa->nombre_programa }}</p>
          <p><strong>Aprendices:</strong> {{ $ficha->aprendices->count() }}</p>
          <p><strong>Jornada:</strong> {{ $ficha->jornada->nombre_jornada }}</p>
        </div>
      </div>
    @endforeach

    @if($fichas->isEmpty())
      <div class="no-resultados">
        <p>No se encontraron fichas con los filtros aplicados.</p>
      </div>
    @endif
  </div>

  <!-- Tabla de Asistencia (oculta inicialmente) -->
  <div class="tabla-container" id="tabla-container" style="display: none;">
    <h3>Asistencia para Ficha <span id="ficha-seleccionada"></span></h3>
    
    <div class="filtros-tabla">
      <div class="input-group">
        <label for="fecha-asistencia">Fecha de asistencia:</label>
        <input type="date" id="fecha-asistencia" class="input-estilizado" value="{{ date('Y-m-d') }}">
      </div>
      <div class="input-group">
        <label for="filtro-nombre">Buscar aprendiz:</label>
        <input type="text" id="filtro-nombre" placeholder="Nombre o documento" onkeyup="filtrarAprendices()">
      </div>
    </div>
    
    <table class="tabla-asistencia">
      <thead>
        <tr>
          <th>Documento</th>
          <th>Nombre</th>
          <th>Correo</th>
          <th>Asistencia</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody id="tabla-body">
        <!-- Filas se generarán dinámicamente -->
      </tbody>
    </table>
    
    <div class="acciones-tabla">
      <button id="btn-guardar" class="btn-guardar">Guardar cambios</button>
      <button class="btn-volver" id="btn-volver" onclick="volverAFichas()">Volver a fichas</button>
    </div>
  </div>
</section>

<script>
function cargarAprendices(idFicha, numeroFicha) {
    // Mostrar loading
    $('#tabla-body').html('<tr><td colspan="5" class="text-center">Cargando aprendices...</td></tr>');
    $('#tabla-container').show();
    $('#fichas-grid').hide();
    $('#filtros-fichas').hide();
    $('#ficha-seleccionada').text(numeroFicha);

    // AJAX para cargar aprendices
    $.ajax({
        url: "{{ route('instructor.obtenerAprendices', '') }}/" + idFicha,
        type: 'GET',
        success: function(response) {
            let html = '';
            response.aprendices.forEach(aprendiz => {
                html += `
                <tr>
                    <td>${aprendiz.cedula}</td>
                    <td>${aprendiz.nombre} ${aprendiz.apellido}</td>
                    <td>${aprendiz.correo}</td>
                    <td>
                        <select class="estado-asistencia" data-aprendiz="${aprendiz.id_usuario}">
                            <option value="Asistio">Asistió</option>
                            <option value="Inasistio">Inasistió</option>
                            <option value="Justificado">Justificado</option>
                        </select>
                    </td>
                    <td>
                        <button class="btn-accion" onclick="justificarAprendiz(${aprendiz.id_usuario})">
                            Justificar
                        </button>
                    </td>
                </tr>`;
            });
            $('#tabla-body').html(html);
        },
        error: function() {
            $('#tabla-body').html('<tr><td colspan="5" class="text-center error">Error al cargar aprendices</td></tr>');
        }
    });
}

function volverAFichas() {
    $('#tabla-container').hide();
    $('#fichas-grid').show();
    $('#filtros-fichas').show();
}

function filtrarAprendices() {
    // Lógica de filtrado
}

function justificarAprendiz(idAprendiz) {
    // Lógica para justificar
}
</script>

@endsection