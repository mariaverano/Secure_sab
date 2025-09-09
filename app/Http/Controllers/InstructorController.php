<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ficha;
use App\Models\Programa;
use App\Models\Jornada;
use App\Models\Usuario;
use App\Models\AsistenciaAmbiente;
use App\Models\Competencia;
use Illuminate\Support\Facades\Auth;

class InstructorController extends Controller
{
    public function gestionarAsistencia(Request $request)
    {
        // Obtener parámetros de filtro
        $fichaFilter = $request->input('ficha');
        $jornadaFilter = $request->input('jornada');
        $fichaSeleccionada = $request->input('ficha_id');
        $fechaAsistencia = $request->input('fecha_asistencia', date('Y-m-d'));

        // Consulta base para fichas
        $query = Ficha::with(['programa', 'jornada'])
                    ->where('estado', 'Activa');

        // Aplicar filtros
        if ($fichaFilter) {
            $query->where('numeroFicha', 'like', "%{$fichaFilter}%");
        }

        if ($jornadaFilter) {
            $query->whereHas('jornada', function($q) use ($jornadaFilter) {
                $q->where('nombre_jornada', $jornadaFilter);
            });
        }

        $fichas = $query->get();
        $jornadas = Jornada::all();

        // Obtener aprendices si hay una ficha seleccionada
        $aprendices = [];
        $fichaActual = null;
        $asistenciasExistentes = [];
        
        if ($fichaSeleccionada) {
            $fichaActual = Ficha::with(['aprendices', 'programa.competencias'])->find($fichaSeleccionada);
            $aprendices = $fichaActual ? $fichaActual->aprendices : [];
            
            // Obtener asistencias existentes para la fecha seleccionada
            $asistenciasExistentes = AsistenciaAmbiente::where('fecha', $fechaAsistencia)
                ->whereIn('id_usuario', $aprendices->pluck('id_usuario'))
                ->pluck('estado_asistencia', 'id_usuario')
                ->toArray();
        }

        return view('Instructor.gestionarAsistencia', compact(
            'fichas', 
            'jornadas', 
            'fichaFilter', 
            'jornadaFilter',
            'fichaSeleccionada',
            'aprendices',
            'fichaActual',
            'fechaAsistencia',
            'asistenciasExistentes'
        ));
    }

    public function guardarAsistencias(Request $request)
    {
        $request->validate([
            'ficha_id' => 'required|exists:ficha,id_ficha',
            'fecha_asistencia' => 'required|date',
            'asistencia' => 'required|array',
            'asistencia.*' => 'in:Asistio,Inasistio,Justificado'
        ]);

        $fichaId = $request->input('ficha_id');
        $fecha = $request->input('fecha_asistencia');
        $asistencias = $request->input('asistencia', []);
        
        // Obtener una competencia relacionada con la ficha
        $ficha = Ficha::with('programa.competencias')->find($fichaId);
        $competenciaId = $ficha->programa->competencias->first()->id_competencia ?? null;

        foreach ($asistencias as $aprendizId => $estado) {
            AsistenciaAmbiente::updateOrCreate(
                [
                    'id_usuario' => $aprendizId,
                    'fecha' => $fecha
                ],
                [
                    'id_instructor' => auth()->id(), 
                    'id_competencia' => $competenciaId,
                    'estado_asistencia' => $estado
                ]
            );
        }

        return redirect()->route('instructor.asistenciaFicha', [
            'fichaId' => $fichaId,
            'fecha' => $fecha
        ])->with('success', 'Asistencias guardadas correctamente');
    }

    public function asistenciaFicha($fichaId, Request $request)
    {
        $fechaAsistencia = $request->input('fecha', date('Y-m-d'));
        
        $ficha = Ficha::with(['aprendices', 'programa.competencias'])->findOrFail($fichaId);
        $aprendices = $ficha->aprendices;
        
        $competenciaId = null;
        if ($ficha->programa && $ficha->programa->competencias->isNotEmpty()) {
            $competenciaId = $ficha->programa->competencias->first()->id_competencia;
        }
        
        $asistenciasExistentes = AsistenciaAmbiente::where('fecha', $fechaAsistencia)
            ->whereIn('id_usuario', $aprendices->pluck('id_usuario'))
            ->pluck('estado_asistencia', 'id_usuario')
            ->toArray();

        // Manejar la solicitud de edición
        $aprendizEditar = null;
        if ($request->has('editar_aprendiz')) {
            $aprendizEditar = Usuario::find($request->editar_aprendiz);
        }

        return view('Instructor.asistenciaFicha', compact(
            'ficha', 'aprendices', 'fechaAsistencia', 'asistenciasExistentes', 
            'competenciaId', 'aprendizEditar'
        ));
    }

    public function editarAprendiz($id, Request $request)
{
    $aprendiz = Usuario::findOrFail($id);
    
    if ($request->isMethod('POST')) {
        // Validar los datos
        $validated = $request->validate([
            'cedula' => 'required|string|max:20',
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:40',
            'correo' => 'required|email|max:40',
            'telefono' => 'nullable|string|max:20'
        ]);
        
        // Actualizar solo los campos permitidos
        $aprendiz->update([
            'cedula' => $validated['cedula'],
            'nombre' => $validated['nombre'],
            'apellido' => $validated['apellido'],
            'correo' => $validated['correo'],
            'telefono' => $validated['telefono'] ?? null
        ]);
        
        return redirect()->route('instructor.asistenciaFicha', [
            'fichaId' => $aprendiz->id_ficha,
            'fecha' => $request->input('fecha_actual', date('Y-m-d'))
        ])->with('success', 'Aprendiz actualizado correctamente');
    }
    
    // Si es GET, redirigir con el aprendiz a editar
    return redirect()->route('instructor.asistenciaFicha', [
        'fichaId' => $aprendiz->id_ficha,
        'editar_aprendiz' => $aprendiz->id_usuario,
        'fecha' => $request->input('fecha_actual', date('Y-m-d'))
    ]);
}

public function novedadesAprendices(Request $request)
{
    try {
        $instructorId = 1;
        
        // CONSULTA CORREGIDA - Eliminar where('j.estado', 'Pendiente')
        $fichas = \DB::table('asistencia_ambiente as aa')
            ->join('usuarios as u', 'aa.id_usuario', '=', 'u.id_usuario')
            ->join('ficha as f', 'u.id_ficha', '=', 'f.id_ficha')
            ->where('aa.id_instructor', $instructorId)
            ->select('f.id_ficha', 'f.numeroFicha')
            ->distinct()
            ->get();

        // CONSULTA CORREGIDA - Eliminar where('j.estado', 'Pendiente')
        $competencias = \DB::table('asistencia_ambiente as aa')
            ->join('competencia as c', 'aa.id_competencia', '=', 'c.id_competencia')
            ->where('aa.id_instructor', $instructorId)
            ->select('c.id_competencia', 'c.nombre_competencia')
            ->distinct()
            ->get();

            // Obtener novedades pendientes
            $novedades = \DB::table('justificacion as j')
                ->join('asistencia_ambiente as aa', 'j.id_asistencia_ambiente', '=', 'aa.id_asistencia_ambiente')
                ->join('usuarios as u', 'aa.id_usuario', '=', 'u.id_usuario')
                ->join('competencia as c', 'aa.id_competencia', '=', 'c.id_competencia')
                ->join('ficha as f', 'u.id_ficha', '=', 'f.id_ficha')
                ->where('aa.id_instructor', $instructorId)
                ->where('j.estado', 'Pendiente')
                ->select(
                    'j.id_justificacion',
                    'j.motivo',
                    'j.soporte',
                    'j.fecha as fecha_solicitud',
                    'aa.fecha as fecha_inasistencia',
                    'aa.id_asistencia_ambiente',
                    'aa.estado_asistencia',
                    'c.nombre_competencia',
                    'c.id_competencia',
                    'u.nombre',
                    'u.apellido',
                    'u.cedula',
                    'u.id_ficha',
                    'f.numeroFicha',
                    'j.estado'
                )
                ->orderBy('j.fecha', 'desc')
                ->get();

            $novedadesCount = $novedades->count();

            return view('instructor.novedades-aprendices', compact('novedades', 'novedadesCount', 'fichas', 'competencias'));

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Error al cargar novedades: ' . $e->getMessage());
        }
    }

    /**
     * Procesar una novedad (aceptar/rechazar)
     */
    public function procesarNovedad(Request $request)
    {
        $request->validate([
            'id_justificacion' => 'required|integer',
            'id_asistencia_ambiente' => 'required|integer',
            'accion' => 'required|in:Aceptar,Rechazar',
            'observaciones' => 'nullable|string|max:500'
        ]);

        try {
            // Iniciar transacción para asegurar consistencia
            \DB::beginTransaction();

            // Actualizar la justificación
            \DB::table('justificacion')
                ->where('id_justificacion', $request->id_justificacion)
                ->update([
                    'estado' => $request->accion,
                    'observaciones_instructor' => $request->observaciones,
                    'fecha_respuesta' => now()
                ]);

            // Actualizar el estado de asistencia según la acción
            $nuevoEstado = ($request->accion == 'Aceptar') ? 'Justificada' : 'Inasistio';
            
            \DB::table('asistencia_ambiente')
                ->where('id_asistencia_ambiente', $request->id_asistencia_ambiente)
                ->update([
                    'estado_asistencia' => $nuevoEstado
                ]);

            \DB::commit();

            return response()->json([
                'success' => true,
                'message' => 'Solicitud ' . strtolower($request->accion) . 'da correctamente',
                'nuevo_estado' => $nuevoEstado
            ]);

        } catch (\Exception $e) {
            \DB::rollBack();
            return response()->json([
                'success' => false,
                'message' => 'Error al procesar la solicitud: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Filtrar novedades por ficha y competencia
     */
    public function filtrarNovedades(Request $request)
    {
        try {
            $instructorId = 1;

            $query = \DB::table('justificacion as j')
                ->join('asistencia_ambiente as aa', 'j.id_asistencia_ambiente', '=', 'aa.id_asistencia_ambiente')
                ->join('usuarios as u', 'aa.id_usuario', '=', 'u.id_usuario')
                ->join('competencia as c', 'aa.id_competencia', '=', 'c.id_competencia')
                ->join('ficha as f', 'u.id_ficha', '=', 'f.id_ficha')
                ->where('aa.id_instructor', $instructorId)
                ->where('j.estado', 'Pendiente');

            // Aplicar filtros
            if ($request->has('ficha') && !empty($request->ficha)) {
                $query->where('u.id_ficha', $request->ficha);
            }

            if ($request->has('competencia') && !empty($request->competencia)) {
                $query->where('c.id_competencia', $request->competencia);
            }

            $novedades = $query->select(
                    'j.id_justificacion',
                    'j.motivo',
                    'j.soporte',
                    'j.fecha as fecha_solicitud',
                    'aa.fecha as fecha_inasistencia',
                    'aa.id_asistencia_ambiente',
                    'aa.estado_asistencia',
                    'c.nombre_competencia',
                    'u.nombre',
                    'u.apellido',
                    'u.cedula',
                    'f.numeroFicha',
                    'j.estado'
                )
                ->orderBy('j.fecha', 'desc')
                ->get();

            return response()->json($novedades);

        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }




public function consultarAsistencias(Request $request)
{
    // Obtener parámetros de filtro
    $fichaId = $request->input('ficha_id');
    $fechaInicio = $request->input('fecha_inicio');
    $fechaFin = $request->input('fecha_fin');
    $fechaUnica = $request->input('fecha_unica');
    $modoFecha = $request->input('modo_fecha', 'rango');
    
    // Obtener fichas
    $fichas = Ficha::with(['programa', 'jornada'])
                ->where('estado', 'Activa')
                ->get();
    
    $resultados = [];
    $fichaSeleccionada = null;
    
    if ($fichaId) {
        $fichaSeleccionada = Ficha::with(['programa', 'jornada'])->find($fichaId);
        
        // Determinar fechas
        if ($modoFecha === 'dia' && $fechaUnica) {
            $fechaInicio = $fechaUnica;
            $fechaFin = $fechaUnica;
        }
        
        if ($fechaInicio && $fechaFin) {
            // 1. Obtener TODOS los aprendices de la ficha
            $aprendices = Usuario::where('id_ficha', $fichaId)
                               ->where('id_rol', 3)
                               ->get();
            
            // 2. Obtener IDs de los aprendices
            $aprendicesIds = $aprendices->pluck('id_usuario');
            
            if ($aprendicesIds->isNotEmpty()) {
                // 3. Obtener asistencias de ESOS aprendices en el rango de fechas
                $asistencias = AsistenciaAmbiente::whereIn('id_usuario', $aprendicesIds)
                    ->whereBetween('fecha', [$fechaInicio, $fechaFin])
                    ->get()
                    ->groupBy(['id_usuario', 'fecha']);
            } else {
                $asistencias = collect([]);
            }
            
            // 4. Organizar resultados de forma MÁS SIMPLE
            foreach ($aprendices as $aprendiz) {
                $usuarioAsistencias = [];
                
                // Para cada fecha en el rango
                $fechaActual = $fechaInicio;
                while ($fechaActual <= $fechaFin) {
                    // Obtener la asistencia para esta fecha y este usuario
                    $asistencia = null;
                    if (isset($asistencias[$aprendiz->id_usuario][$fechaActual])) {
                        $asistencia = $asistencias[$aprendiz->id_usuario][$fechaActual][0];
                    }
                    
                    $usuarioAsistencias[$fechaActual] = $asistencia;
                    
                    // Avanzar al siguiente día
                    $fechaActual = date('Y-m-d', strtotime($fechaActual . ' +1 day'));
                }
                
                $resultados[$aprendiz->id_usuario] = [
                    'usuario' => $aprendiz,
                    'asistencias' => $usuarioAsistencias
                ];
            }
        }
    }
    
    // Pasar datos adicionales a la vista
    $fichasConCount = $fichas->map(function ($ficha) {
        return [
            'ficha' => $ficha,
            'aprendices_count' => Usuario::where('id_ficha', $ficha->id_ficha)
                                       ->where('id_rol', 3)
                                       ->count()
        ];
    });
    
    return view('Instructor.consultarAsistencias', compact(
        'fichasConCount',
        'fichaSeleccionada',
        'resultados',
        'fichaId',
        'fechaInicio',
        'fechaFin',
        'fechaUnica',
        'modoFecha'
    ));
}




    // Métodos básicos para evitar errores en el layout
    public function perfil()
    {
        return view('Instructor.perfil')->with('layout', 'mainI');
    }



}