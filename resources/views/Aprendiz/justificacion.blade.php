@extends('layouts.main')

@section('content')
<section id="radicar-solicitud-section" class="content-section" aria-labelledby="radicar-solicitud-heading">
    <h2 id="radicar-solicitud-heading">Radicar Solicitud</h2>

    {{-- Mensajes --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <form action="{{ route('radicarJustificacion') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-row">
            <div class="form-group flex-item">
                <label for="documentoIdentidad">Documento de Identidad:</label>
                <input type="text" id="documentoIdentidad" name="documentoIdentidad" placeholder="Ej: 123456789" required>
            </div>

            <div class="form-group flex-item">
                <label for="fechaSolicitud">Fecha de Solicitud:</label>
                <input type="date" id="fechaSolicitud" name="fechaSolicitud" required>
            </div>

            <div class="form-group flex-item">
                <label for="fechaInasistencia">Fecha que Inasistió:</label>
                <input type="date" id="fechaInasistencia" name="fechaInasistencia" required>
            </div>
        </div>

        <div class="form-group flex-item">
            <label for="descripcionSolicitud">Descripción / Motivo:</label>
            <select id="descripcionSolicitud" name="descripcionSolicitud" required onchange="mostrarOtrasJustificaciones()">
                <option value="">Seleccione un motivo</option>
                <option value="Cita Médica">Cita Médica</option>
                <option value="Entrevista Laboral">Entrevista Laboral</option>
                <option value="Diligencia Personal">Diligencia Personal</option>
                <option value="Fuerza Mayor">Fuerza Mayor</option>
                <option value="Otras">Otras (especifique)</option>
            </select>
        </div>

        <div class="form-group flex-item" id="otrasJustificacionesGroup" style="display:none;">
            <label for="otrasJustificaciones">Especifique su justificación:</label>
            <textarea id="otrasJustificaciones" name="otrasJustificaciones" rows="4" placeholder="Describa detalladamente su justificación..."></textarea>
        </div>

        <div class="form-group flex-item">
            <label for="competenciaJustificacion">Competencia:</label>
            <select id="competenciaJustificacion" name="competenciaJustificacion[]" multiple="multiple" required>
                <option value="">Seleccione una o más competencias</option>
                @if(isset($competencias) && count($competencias) > 0)
                    @foreach($competencias as $competencia)
                        <option value="{{ $competencia->nombre_competencia }}">
                            {{ $competencia->nombre_competencia }}
                        </option>
                    @endforeach
                @else
                    <option value="Base De Datos">Base De Datos</option>
                    <option value="Ingeneria I">Ingeneria I</option>
                    <option value="Arquitectura I">Arquitectura I</option>
                    <option value="Algoritmos I">Algoritmos I</option>
                @endif
            </select>
            <small>Mantén presionada la tecla Ctrl para seleccionar múltiples opciones</small>
        </div>

        <div class="form-group">
            <label for="evidencia">Adjuntar Evidencia (Obligatorio):</label>
            <input type="file" id="evidencia" name="evidencia" accept=".pdf,.doc,.docx,.jpg,.png" required>
            <small>Formato permitido: PDF, DOC, DOCX, JPG, PNG.</small>
        </div>

        <button type="submit" class="btn primary-btn">Enviar Solicitud</button>
    </form>
</section>

<script>
function mostrarOtrasJustificaciones() {
    const sel = document.getElementById('descripcionSolicitud');
    const grp = document.getElementById('otrasJustificacionesGroup');
    grp.style.display = sel.value === 'Otras' ? 'block' : 'none';
}
</script>
@endsection