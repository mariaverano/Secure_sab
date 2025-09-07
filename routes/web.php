<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JustificacionController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\EstadoJustificacionController;
use App\Http\Controllers\InstructorController;


Route::get('/', function () {
    return redirect()->route('instructor.gestionarAsistencia');
});

    //----------------------------------------------------------------------------------------------------------------------
    //----------------------------------------------------------------------------------------------------------------------
    //----------------------------------------------------------------------------------------------------------------------
    //RUTAS INTERFAZ APRENDIZ


// Ruta principal - ahora apunta a tu formulario de justificación


Route::get('/asistencia', [AsistenciaController::class, 'consultarAsistencia'])->name('consultarAsistencia');
// Se corrige el nombre de la ruta para que coincida con lo que el formulario busca.

// Ruta para mostrar el formulario de justificación
//Route::get('/justificacion', [JustificacionController::class, 'mostrarFormulario'])
  //  ->name('mostrarJustificacion');

// Ruta para procesar el formulario
Route::post('/radicar-justificacion', [JustificacionController::class, 'guardar'])
    ->name('radicarJustificacion');

// Ruta para descargar evidencias (opcional)
Route::get('/justificacion/descargar/{nombreArchivo}', [JustificacionController::class, 'descargarEvidencia'])
    ->name('descargarEvidencia');

// Ruta principal que usa el controlador
//Route::get('/', [JustificacionController::class, 'mostrarFormulario']);

// Ruta alternativa para el formulario
Route::get('/justificacion', [JustificacionController::class, 'mostrarFormulario'])
    ->name('mostrarJustificacion');

// Ruta para estado de justificaciones (sin parámetros)
Route::get('/estado-justificaciones', [EstadoJustificacionController::class, 'mostrarEstado'])
    ->name('estadoJustificaciones');

// Ruta para descargar evidencias
Route::get('/descargar-evidencia/{nombreArchivo}', [EstadoJustificacionController::class, 'descargarEvidencia'])
    ->name('descargarEvidencia');


    //----------------------------------------------------------------------------------------------------------------------
    //----------------------------------------------------------------------------------------------------------------------
    //----------------------------------------------------------------------------------------------------------------------
    //RUTAS INTERFAZ INSTRUCTOR



     // Gestión de asistencias (SIN JavaScript)
    Route::get('/gestionar-asistencias', [InstructorController::class, 'gestionarAsistencia'])
        ->name('instructor.gestionarAsistencias');
    Route::post('/guardar-asistencias', [InstructorController::class, 'guardarAsistencias'])
        ->name('instructor.guardarAsistencias');
    Route::get('/justificar-aprendiz/{id}', [InstructorController::class, 'justificarAprendiz'])
        ->name('instructor.justificarAprendiz');
    
    // Otras rutas
    Route::get('/consultar-asistencias', [InstructorController::class, 'consultarAsistencias'])
        ->name('instructor.consultarAsistencias');
    Route::get('/novedades-aprendices', [InstructorController::class, 'novedadesAprendices'])
        ->name('instructor.novedadesAprendices');
    Route::get('/generar-reportes', [InstructorController::class, 'generarReportes'])
        ->name('instructor.generarReportes');
    Route::get('/perfil', [InstructorController::class, 'perfil'])
        ->name('instructor.perfil');
});