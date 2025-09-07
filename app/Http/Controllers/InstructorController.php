<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Ficha;
use App\Models\Programa;
use App\Models\Jornada;
use App\Models\Usuario;

class InstructorController extends Controller
{
    public function dashboard()
    {
        return view('Instructor.dashboard')->with('layout', 'mainI');
    }
    
    public function gestionarAsistencia(Request $request)
    {
        // Obtener parámetros de filtro
        $fichaFilter = $request->input('ficha');
        $jornadaFilter = $request->input('jornada');
        $fichaSeleccionada = $request->input('ficha_id');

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
        
        if ($fichaSeleccionada) {
            $fichaActual = Ficha::with(['aprendices'])->find($fichaSeleccionada);
            $aprendices = $fichaActual ? $fichaActual->aprendices : [];
        }

        return view('Instructor.gestionarAsistencia', compact(
            'fichas', 
            'jornadas', 
            'fichaFilter', 
            'jornadaFilter',
            'fichaSeleccionada',
            'aprendices',
            'fichaActual'
        ));
    }

    public function guardarAsistencias(Request $request)
    {
        // Lógica para guardar las asistencias
        $asistencias = $request->input('asistencia', []);
        $fichaId = $request->input('ficha_id');
        $fecha = $request->input('fecha_asistencia');

        // Aquí va la lógica para guardar en la base de datos
        foreach ($asistencias as $aprendizId => $estado) {
            // Guardar cada asistencia
            // Ejemplo: 
            // AsistenciaAmbiente::updateOrCreate([...]);
        }

        return redirect()->route('instructor.gestionarAsistencias', [
            'ficha_id' => $fichaId,
            'fecha_asistencia' => $fecha
        ])->with('success', 'Asistencias guardadas correctamente');
    }

    public function justificarAprendiz($id)
    {
        // Lógica para justificar a un aprendiz
        return view('Instructor.justificarAprendiz', [
            'aprendizId' => $id
        ])->with('layout', 'mainI');
    }
    
    public function consultarAsistencias()
    {
        return view('Instructor.consultarAsistencias')->with('layout', 'mainI');
    }
    
    public function novedadesAprendices()
    {
        return view('Instructor.novedadesAprendices')->with('layout', 'mainI');
    }
    
    public function generarReportes()
    {
        return view('Instructor.generarReportes')->with('layout', 'mainI');
    }
    
    public function perfil()
    {
        return view('Instructor.perfil')->with('layout', 'mainI');
    }
}