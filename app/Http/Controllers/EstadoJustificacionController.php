<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EstadoJustificacionController extends Controller
{
    public function mostrarEstado(Request $request)
    {
        // ID del usuario fijo (en tu caso el 11)
        $idUsuario = 11;
        
        // Obtener parámetros de filtro
        $competencia = $request->input('competencia');
        $fecha = $request->input('fecha');
        
        // Consulta base
        $query = DB::table('justificacion as j')
            ->join('asistencia_ambiente as aa', 'j.id_asistencia_ambiente', '=', 'aa.id_asistencia_ambiente')
            ->join('competencia as c', 'aa.id_competencia', '=', 'c.id_competencia')
            ->where('aa.id_usuario', $idUsuario);

        // Aplicar filtros
        if ($competencia) {
            $query->where('c.nombre_competencia', 'like', '%' . $competencia . '%');
        }

        if ($fecha) {
            $query->where('aa.fecha', $fecha);
        }

        // Obtener justificaciones
        $justificaciones = $query
            ->select(
                'j.fecha as fecha_solicitud',
                'aa.fecha as fecha_inasistencia',
                'c.nombre_competencia',
                'j.motivo',
                'j.estado',
                'j.soporte'
            )
            ->orderBy('j.fecha', 'desc')
            ->get();

        // Obtener datos del usuario
        $usuario = DB::table('usuarios')
            ->where('id_usuario', $idUsuario)
            ->first();

        return view('Aprendiz.justificacionEstado', compact('justificaciones', 'usuario', 'competencia', 'fecha'));
    }

    public function descargarEvidencia($nombreArchivo)
    {
        $ruta = 'evidencias_justificaciones/' . $nombreArchivo;
        
        if (Storage::disk('local')->exists($ruta)) {
            return Storage::disk('local')->download($ruta);
        }
        
        abort(404, 'Archivo no encontrado');
    }
}