<?php

namespace App\Http\Controllers;

use App\Models\AsistenciaAmbiente;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function consultarAsistencia(Request $request)
    {
        // 1. Inicia la consulta
        $asistenciasQuery = AsistenciaAmbiente::with('usuario', 'instructor', 'competencia');

        // 2. Aplica los filtros condicionalmente
        $asistenciasQuery->when($request->filled('fecha'), function ($query) use ($request) {
            $query->where('fecha', $request->input('fecha'));
        });

        $asistenciasQuery->when($request->filled('competencia'), function ($query) use ($request) {
            $query->whereHas('competencia', function ($q) use ($request) {
                $q->where('nombre_competencia', 'like', '%' . $request->input('competencia') . '%');
            });
        });

        $asistenciasQuery->when($request->filled('instructor'), function ($query) use ($request) {
            $query->whereHas('instructor', function ($q) use ($request) {
                $q->where('nombre', 'like', '%' . $request->input('instructor') . '%');
            });
        });

        // 3. Obtiene los resultados
        $asistencias = $asistenciasQuery->get();

        return view('Aprendiz.indexA', compact('asistencias'));
    }
}