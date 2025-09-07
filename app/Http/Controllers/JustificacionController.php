<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class JustificacionController extends Controller
{
    public function guardar(Request $request)
    {
        // Validación de datos
        $validator = Validator::make($request->all(), [
            'documentoIdentidad' => 'required|string|max:20',
            'fechaSolicitud' => 'required|date',
            'fechaInasistencia' => 'required|date',
            'descripcionSolicitud' => 'required|string',
            'evidencia' => 'required|file|mimes:pdf,doc,docx,jpg,png|max:2048',
            'competenciaJustificacion' => 'sometimes|array'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        try {
            DB::beginTransaction();

            // 1. Buscar el usuario por cédula
            $usuario = DB::table('usuarios')
                ->where('cedula', $request->documentoIdentidad)
                ->first();

            if (!$usuario) {
                return redirect()->back()
                    ->with('error', 'Usuario no encontrado con la cédula proporcionada')
                    ->withInput();
            }

            // 2. Buscar TODAS las asistencias a justificar de esa fecha
            $asistencias = DB::table('asistencia_ambiente')
                ->where('id_usuario', $usuario->id_usuario)
                ->where('fecha', $request->fechaInasistencia)
                ->where('estado_asistencia', 'Inasistio')
                ->get();

            if ($asistencias->isEmpty()) {
                return redirect()->back()
                    ->with('error', 'No se encontraron registros de inasistencia para la fecha indicada')
                    ->withInput();
            }

            // 3. Guardar archivo de evidencia en storage/private
            $rutaArchivo = null;
            if ($request->hasFile('evidencia')) {
                $archivo = $request->file('evidencia');
                $nombreArchivo = time() . '_' . $archivo->getClientOriginalName();
                
                // Guardar en storage/app/private (tu configuración actual)
                $rutaArchivo = $archivo->storeAs('evidencias_justificaciones', $nombreArchivo, 'local');
            }

            // 4. Preparar el motivo
            $motivo = $request->descripcionSolicitud;
            if ($motivo === 'Otras' && $request->filled('otrasJustificaciones')) {
                $motivo = $request->otrasJustificaciones;
            }

            // 5. Obtener competencias seleccionadas
            $competenciasSeleccionadas = $request->input('competenciaJustificacion', []);
            
            if (empty($competenciasSeleccionadas)) {
                return back()->with('error', 'Debe seleccionar al menos una competencia');
            }

            $justificacionesCreadas = 0;
            $competenciasJustificadas = [];

            // 6. Por cada inasistencia, verificar y crear justificación
            foreach ($asistencias as $asistencia) {
                $competenciaAsistencia = DB::table('competencia')
                    ->where('id_competencia', $asistencia->id_competencia)
                    ->first();

                // Validar que la competencia de la asistencia esté entre las seleccionadas
                if ($competenciaAsistencia && in_array($competenciaAsistencia->nombre_competencia, $competenciasSeleccionadas)) {
                    
                    // Verificar que no exista ya justificación para esta asistencia
                    $justificacionExistente = DB::table('justificacion')
                        ->where('id_asistencia_ambiente', $asistencia->id_asistencia_ambiente)
                        ->first();

                    if (!$justificacionExistente) {
                        // Insertar en la tabla justificacion
                        DB::table('justificacion')->insert([
                            'id_asistencia_ambiente' => $asistencia->id_asistencia_ambiente,
                            'motivo' => $motivo,
                            'soporte' => $rutaArchivo,
                            'fecha' => $request->fechaSolicitud,
                            'estado' => 'Pendiente',
                        ]);

                        $justificacionesCreadas++;
                        $competenciasJustificadas[] = $competenciaAsistencia->nombre_competencia;
                    }
                }
            }

            DB::commit();

            if ($justificacionesCreadas > 0) {
                return redirect()->back()
                    ->with('success', 
                        "✅ $justificacionesCreadas justificación(es) radicada(s) exitosamente. " .
                        "Competencias: " . implode(', ', $competenciasJustificadas)
                    );
            } else {
                return back()->with('error', 
                    'No se crearon justificaciones. ' .
                    'Posibles causas: ya existen justificaciones o no coinciden las competencias'
                );
            }

        } catch (\Exception $e) {
            DB::rollBack();
            
            return redirect()->back()
                ->with('error', 'Error al radicar la solicitud: ' . $e->getMessage())
                ->withInput();
        }
    }

    // Método para mostrar el formulario con competencias
    public function mostrarFormulario()
    {
        $competencias = DB::table('competencia')
            ->select('id_competencia', 'nombre_competencia')
            ->get();
            
        return view('Aprendiz.justificacion', compact('competencias'));
    }

    // Método para descargar la evidencia (opcional)
    public function descargarEvidencia($nombreArchivo)
    {
        $ruta = 'evidencias_justificaciones/' . $nombreArchivo;
        
        if (Storage::disk('local')->exists($ruta)) {
            return Storage::disk('local')->download($ruta);
        }
        
        abort(404, 'Archivo no encontrado');
    }
}