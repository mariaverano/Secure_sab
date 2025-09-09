@extends('layouts.mainI')

@section('contentA')
<section class="content-section">
    <h2>Registrar Asistencia - Ficha {{ $ficha->numeroFicha }}</h2>
    
    <!-- Formulario de edición -->
    @if(isset($aprendizEditar))
    <div class="formulario-edicion" style="background: #f9f9f9; padding: 20px; margin-bottom: 20px; border-radius: 5px;">
        <h3>Editando Aprendiz: {{ $aprendizEditar->nombre }} {{ $aprendizEditar->apellido }}</h3>
        
        <form method="POST" action="{{ route('instructor.editarAprendiz', $aprendizEditar->id_usuario) }}">
            @csrf
            <input type="hidden" name="fecha_actual" value="{{ $fechaAsistencia }}">
            
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                <div class="input-group">
                    <label for="cedula">Cédula:</label>
                    <input type="text" id="cedula" name="cedula" value="{{ old('cedula', $aprendizEditar->cedula) }}" 
                           class="input-estilizado" required>
                </div>
                
                <div class="input-group">
                    <label for="nombre">Nombre:</label>
                    <input type="text" id="nombre" name="nombre" value="{{ old('nombre', $aprendizEditar->nombre) }}" 
                           class="input-estilizado" required>
                </div>
                
                <div class="input-group">
                    <label for="apellido">Apellido:</label>
                    <input type="text" id="apellido" name="apellido" value="{{ old('apellido', $aprendizEditar->apellido) }}" 
                           class="input-estilizado" required>
                </div>
                
                <div class="input-group">
                    <label for="correo">Correo:</label>
                    <input type="email" id="correo" name="correo" value="{{ old('correo', $aprendizEditar->correo) }}" 
                           class="input-estilizado" required>
                </div>
                
                <div class="input-group">
                    <label for="telefono">Teléfono:</label>
                    <input type="text" id="telefono" name="telefono" value="{{ old('telefono', $aprendizEditar->telefono) }}" 
                           class="input-estilizado">
                </div>
            </div>
            
            <div style="margin-top: 20px; display: flex; gap: 10px;">
                <button type="submit" class="btn-guardar">Guardar cambios</button>
                <a href="{{ route('instructor.asistenciaFicha', ['fichaId' => $ficha->id_ficha, 'fecha' => $fechaAsistencia]) }}" 
                   class="btn-volver">Cancelar</a>
            </div>
        </form>
    </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif
    
    <div class="filtros-tabla">
        <form method="GET" action="{{ route('instructor.asistenciaFicha', $ficha->id_ficha) }}">
            <div class="input-group">
                <label for="fecha-asistencia">Fecha de asistencia:</label>
                <input type="date" name="fecha" value="{{ $fechaAsistencia }}" 
                       class="input-estilizado" required>
            </div>
            <button type="submit" class="btn btn-buscar">Actualizar fecha</button>
        </form>
    </div>
    
    <!-- Formulario principal de asistencias -->
    <form method="POST" action="{{ route('instructor.guardarAsistencias') }}">
        @csrf
        <input type="hidden" name="ficha_id" value="{{ $ficha->id_ficha }}">
        <input type="hidden" name="fecha_asistencia" value="{{ $fechaAsistencia }}">
        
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
                        </select>
                    </td>
                   <td>
    <!-- Cambiar el botón a type="button" y usar onclick -->
    <button type="button" class="btn-modificar" 
            onclick="location.href='{{ route('instructor.asistenciaFicha', ['fichaId' => $ficha->id_ficha, 'editar_aprendiz' => $aprendiz->id_usuario, 'fecha' => $fechaAsistencia]) }}'">
        <i class="fas fa-edit me-1"></i> Modificar
    </button>
</td>
                </tr>
                @endforeach
            </tbody>
        </table>
        
        <div class="acciones-tabla">
            <button type="submit" class="btn-guardar">Guardar cambios</button>
            <a href="{{ route('instructor.gestionarAsistencias') }}" class="btn-volver">Volver a fichas</a>
        </div>
    </form>
</section>
@endsection