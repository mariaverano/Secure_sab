@extends('layouts.mainI')

@section('contentC')
<section id="consultar-asistencias-section" class="content-section" aria-labelledby="consultar-asistencias-heading">
  <h2 id="consultar-asistencias-heading">Consultar Asistencias</h2>
  
  <form method="GET" action="{{ route('instructor.consultarAsistencias') }}" class="formulario-consulta">
    <div class="fila-formulario">
      <div class="input-group">
        <label for="selector-ficha">Ficha:</label>
        <select id="selector-ficha" name="ficha_id" class="input-estilizado" required>
          <option value="">-- Seleccione una ficha --</option>
          @foreach($fichasConCount as $item)
            <option value="{{ $item['ficha']->id_ficha }}" {{ $fichaId == $item['ficha']->id_ficha ? 'selected' : '' }}>
              {{ $item['ficha']->numeroFicha }} - {{ $item['ficha']->programa->nombre_programa }} ({{ $item['aprendices_count'] }} aprendices)
            </option>
          @endforeach
        </select>
      </div>
      
      <div class="input-group">
        <label for="modo-fecha">Ver por:</label>
        <select id="modo-fecha" name="modo_fecha" class="input-estilizado" onchange="this.form.submit()">
          <option value="rango" {{ ($modoFecha ?? 'rango') == 'rango' ? 'selected' : '' }}>Rango de fechas</option>
          <option value="dia" {{ ($modoFecha ?? 'rango') == 'dia' ? 'selected' : '' }}>Día específico</option>
        </select>
      </div>
    </div>

    <div class="fila-formulario">
      @if(($modoFecha ?? 'rango') == 'rango')
        <div class="input-group">
          <label for="fecha-inicio">Desde:</label>
          <input type="date" id="fecha-inicio" name="fecha_inicio" value="{{ $fechaInicio ?? '' }}" class="input-estilizado">
        </div>
        
        <div class="input-group">
          <label for="fecha-fin">Hasta:</label>
          <input type="date" id="fecha-fin" name="fecha_fin" value="{{ $fechaFin ?? '' }}" class="input-estilizado">
        </div>
      @else
        <div class="input-group">
          <label for="fecha-unica">Día:</label>
          <input type="date" id="fecha-unica" name="fecha_unica" value="{{ $fechaUnica ?? '' }}" class="input-estilizado">
        </div>
      @endif
    </div>

    <div class="fila-formulario">
      <button type="submit" class="btn-consulta">Consultar</button>
    </div>
  </form>

  <div class="resultados-consulta">
    @if(isset($fichaId) && ($fechaInicio || $fechaUnica))
      @if(count($resultados) > 0)
        <div class="tabla-container" id="tabla-consulta-container" style="display: block !important;">
          <h3>Resultados para Ficha {{ $fichaSeleccionada->numeroFicha }}</h3>
          
          @php
            $fechasConRegistros = [];
            foreach ($resultados as $usuarioData) {
              foreach (array_keys($usuarioData['asistencias']) as $fecha) {
                if (!in_array($fecha, $fechasConRegistros)) {
                  $fechasConRegistros[] = $fecha;
                }
              }
            }
            sort($fechasConRegistros);
          @endphp
          
          <table class="tabla-consulta" style="width: 100%; border-collapse: collapse;">
            <thead>
              <tr>
                <th style="padding: 12px; background: #007bff; color: white;">Documento</th>
                <th style="padding: 12px; background: #007bff; color: white;">Nombre</th>
                <th style="padding: 12px; background: #007bff; color: white;">Apellidos</th>
                <th style="padding: 12px; background: #007bff; color: white;">Correo</th>
                @foreach($fechasConRegistros as $fecha)
                  <th style="padding: 12px; background: #007bff; color: white;">{{ \Carbon\Carbon::parse($fecha)->format('d/m/Y') }}</th>
                @endforeach
                <th style="padding: 12px; background: #007bff; color: white;">Asistencia Total</th>
              </tr>
            </thead>
            <tbody>
              @foreach($resultados as $usuarioData)
                @php
                  $usuario = $usuarioData['usuario'];
                  $asistencias = $usuarioData['asistencias'];
                  $totalAsistencias = 0;
                  $totalDias = count($fechasConRegistros);
                @endphp
                <tr>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $usuario->cedula }}</td>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $usuario->nombre }}</td>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $usuario->apellido }}</td>
                  <td style="padding: 10px; border: 1px solid #dee2e6;">{{ $usuario->correo }}</td>
                  
                  @foreach($fechasConRegistros as $fecha)
                    @php
                      $asistencia = $asistencias[$fecha] ?? null;
                      
                      if ($asistencia) {
                        $estado = $asistencia->estado_asistencia;
                      } else {
                        $estado = 'sin-registro';
                      }
                      
                      $simbolo = '';
                      if ($estado === 'Asistio') {
                        $simbolo = '✓';
                        $totalAsistencias++;
                      } elseif ($estado === 'Justificado') {
                        $simbolo = 'J';
                      } elseif ($estado === 'Inasistio') {
                        $simbolo = '✗';
                      }
                      
                      $color_style = '';
                      if ($estado === 'Asistio') {
                        $color_style = 'background: #d4edda; color: #155724;';
                      } elseif ($estado === 'Inasistio') {
                        $color_style = 'background: #f8d7da; color: #721c24;';
                      } elseif ($estado === 'Justificado') {
                        $color_style = 'background: #fff3cd; color: #856404;';
                      } else {
                        $color_style = 'background: #ffffff; color: #6c757d;';
                      }
                    @endphp
                    <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center; {{ $color_style }} font-weight: bold;">
                      {{ $simbolo }}
                    </td>
                  @endforeach
                  
                  <td style="padding: 10px; border: 1px solid #dee2e6; text-align: center; background: #e8f5e8; font-weight: bold;">
                    {{ $totalAsistencias }}
                  </td>
                </tr>
              @endforeach
            </tbody>
          </table>
        </div>
      @else
        <div class="mensaje-vacio">
          <p>No se encontraron registros de asistencia para los filtros seleccionados.</p>
        </div>
      @endif
    @else
      <div id="mensaje-vacio" class="mensaje-vacio">
        <p>Seleccione una ficha y fechas para ver los registros de asistencia</p>
      </div>
    @endif
  </div>

  <style>
  .estado-asistio {
    background-color: #d4edda;
    color: #155724;
    text-align: center;
    font-weight: bold;
  }

  .estado-inasistio {
    background-color: #f8d7da;
    color: #721c24;
    text-align: center;
    font-weight: bold;
  }

  .estado-justificado {
    background-color: #fff3cd;
    color: #856404;
    text-align: center;
    font-weight: bold;
  }

  .asistencia-total {
    font-weight: bold;
    text-align: center;
    background-color: #e9ecef;
  }

  .mensaje-vacio {
    text-align: center;
    padding: 20px;
    background-color: #f8f9fa;
    border: 1px solid #dee2e6;
    border-radius: 5px;
    margin: 20px 0;
  }

  .highlighted-row {
    background-color: #add8e6 !important; /* light blue */
  }
  </style>

  <script>
  document.addEventListener('DOMContentLoaded', function() {
    const rows = document.querySelectorAll('.tabla-consulta tbody tr');

    rows.forEach(row => {
      row.addEventListener('dblclick', function() {
        this.classList.toggle('highlighted-row');
      });
    });
  });
  </script>
</section>
@endsection