@extends('layouts.mainI')

@section('contentI')

<section id="gestionar-asistencias-section" class="content-section active-section" aria-labelledby="gestionar-asistencias-heading">
  <h2 id="gestionar-asistencias-heading">Gestionar Asistencias</h2>
  
  <!-- Filtros -->
  <div class="filtros-fichas" id="filtros-fichas">
    <form method="GET" action="{{ route('instructor.gestionarAsistencias') }}">
      @if($fichaSeleccionada)
        <input type="hidden" name="ficha_id" value="{{ $fichaSeleccionada }}">
      @endif
      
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
      <a href="{{ route('instructor.gestionarAsistencias') }}" class="btn btn-limpiar">Limpiar</a>
    </form>
  </div>

  <!-- Mostrar tabla SI hay ficha seleccionada -->
  @if($fichaSeleccionada && $fichaActual)
    <div class="tabla-container" id="tabla-container">
      <h3>Asistencia para Ficha {{ $fichaActual->numeroFicha }}</h3>
      
      <div class="filtros-tabla">
        <form method="GET" action="{{ route('instructor.gestionarAsistencias') }}">
          <input type="hidden" name="ficha_id" value="{{ $fichaSeleccionada }}">
          <input type="hidden" name="ficha" value="{{ $fichaFilter }}">
          <input type="hidden" name="jornada" value="{{ $jornadaFilter }}">
          
          <div class="input-group">
            <label for="fecha-asistencia">Fecha de asistencia:</label>
            <input type="date" id="fecha-asistencia" name="fecha_asistencia" 
                   class="input-estilizado" value="{{ request('fecha_asistencia', date('Y-m-d')) }}">
          </div>
          
          <button type="submit" class="btn btn-buscar">Actualizar fecha</button>
        </form>
      </div>
      
      <form method="POST" action="{{ route('instructor.guardarAsistencias') }}">
        @csrf
        <input type="hidden" name="ficha_id" value="{{ $fichaSeleccionada }}">
        <input type="hidden" name="fecha_asistencia" value="{{ request('fecha_asistencia', date('Y-m-d')) }}">
        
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
          <tbody>
            @foreach($aprendices as $aprendiz)
            <tr>
              <td>{{ $aprendiz->cedula }}</td>
              <td>{{ $aprendiz->nombre }} {{ $aprendiz->apellido }}</td>
              <td>{{ $aprendiz->correo }}</td>
              <td>
                <select name="asistencia[{{ $aprendiz->id_usuario }}]" class="estado-asistencia">
                  <option value="Asistio" {{ ($asistenciasExistentes[$aprendiz->id_usuario] ?? '') == 'Asistio' ? 'selected' : '' }}>Asistió</option>
                  <option value="Inasistio" {{ ($asistenciasExistentes[$aprendiz->id_usuario] ?? '') == 'Inasistio' ? 'selected' : '' }}>Inasistió</option>
                  <option value="Justificado" {{ ($asistenciasExistentes[$aprendiz->id_usuario] ?? '') == 'Justificado' ? 'selected' : '' }}>Justificado</option>
                </select>
              </td>
              <td>
                <a href="{{ route('instructor.justificarAprendiz', $aprendiz->id_usuario) }}" 
                   class="btn-accion">
                  Justificar
                </a>
              </td>
            </tr>
            @endforeach
          </tbody>
        </table>
        
        <div class="acciones-tabla">
          <button type="submit" class="btn-guardar">Guardar cambios</button>
          <a href="{{ route('instructor.gestionarAsistencias', [
              'ficha' => $fichaFilter,
              'jornada' => $jornadaFilter
          ]) }}" class="btn-volver">Volver a fichas</a>
        </div>
      </form>
    </div>
  @endif

  <!-- Grid de Fichas (oculto si hay tabla visible) -->
  <div class="fichas-grid" id="fichas-grid" 
       style="{{ $fichaSeleccionada ? 'display: none;' : 'display: grid;' }}">
    
    @foreach($fichas as $ficha)
      <div class="ficha-card {{ $loop->iteration % 3 == 0 ? 'verde-oscuro' : ($loop->iteration % 2 == 0 ? 'verde-medio' : 'verde-claro') }}">
        <div class="ficha-content">
          <h3>Ficha {{ $ficha->numeroFicha }}</h3>
          <p><strong>Programa:</strong> {{ $ficha->programa->nombre_programa }}</p>
          <p><strong>Aprendices:</strong> {{ $ficha->aprendices->count() }}</p>
          <p><strong>Jornada:</strong> {{ $ficha->jornada->nombre_jornada }}</p>
          
          <!-- Form para seleccionar ficha -->
          <form method="GET" action="{{ route('instructor.asistenciaFicha', $ficha->id_ficha) }}">
    <input type="hidden" name="fecha" value="{{ date('Y-m-d') }}">
    <button type="submit" class="btn-seleccionar">Seleccionar Ficha</button>
</form>
        </div>
      </div>
    @endforeach

    @if($fichas->isEmpty())
      <div class="no-resultados">
        <p>No se encontraron fichas con los filtros aplicados.</p>
      </div>
    @endif
  </div>
</section>

@endsection