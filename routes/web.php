<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JustificacionController;
use App\Http\Controllers\AsistenciaController;
use App\Http\Controllers\EstadoJustificacionController;
use App\Http\Controllers\InstructorController;

//----------------------------------------------------------------------------------------------------------------------
// RUTA PRINCIPAL - REDIRIGE AL INSTRUCTOR
//----------------------------------------------------------------------------------------------------------------------
Route::get('/', function () {
    return redirect()->route('instructor.gestionarAsistencias');
});

//----------------------------------------------------------------------------------------------------------------------
// RUTAS INTERFAZ APRENDIZ
//----------------------------------------------------------------------------------------------------------------------
Route::get('/asistencia', [AsistenciaController::class, 'consultarAsistencia'])->name('consultarAsistencia');
Route::post('/radicar-justificacion', [JustificacionController::class, 'guardar'])->name('radicarJustificacion');
Route::get('/justificacion/descargar/{nombreArchivo}', [JustificacionController::class, 'descargarEvidencia'])->name('descargarEvidencia');
Route::get('/justificacion', [JustificacionController::class, 'mostrarFormulario'])->name('mostrarJustificacion');
Route::get('/estado-justificaciones', [EstadoJustificacionController::class, 'mostrarEstado'])->name('estadoJustificaciones');
Route::get('/descargar-evidencia/{nombreArchivo}', [EstadoJustificacionController::class, 'descargarEvidencia'])->name('descargarEvidencia');

//----------------------------------------------------------------------------------------------------------------------
// RUTAS INTERFAZ INSTRUCTOR (CON PREFIX)
//----------------------------------------------------------------------------------------------------------------------
Route::prefix('instructor')->group(function () {
    // Gestión de asistencias
    Route::get('/gestionar-asistencias', [InstructorController::class, 'gestionarAsistencia'])
        ->name('instructor.gestionarAsistencias');
    
    Route::post('/guardar-asistencias', [InstructorController::class, 'guardarAsistencias'])
        ->name('instructor.guardarAsistencias');
    
    Route::get('/asistencia-ficha/{fichaId}', [InstructorController::class, 'asistenciaFicha'])
        ->name('instructor.asistenciaFicha');
    
    Route::post('/aprendiz/{id}/editar', [InstructorController::class, 'editarAprendiz'])
        ->name('instructor.editarAprendiz');
        
    Route::get('/instructor/consultar-asistencias', [InstructorController::class, 'consultarAsistencias'])
    ->name('instructor.consultarAsistencias');

// Ruta para novedades de aprendices
    Route::get('/novedades-aprendices', [InstructorController::class, 'novedadesAprendices'])
        ->name('instructor.novedadesAprendices');
    
    // Ruta para procesar novedades (POST)
    Route::post('/procesar-novedad', [InstructorController::class, 'procesarNovedad'])
        ->name('instructor.procesarNovedad');
    
    // Ruta para filtrar novedades (GET)
    Route::get('/filtrar-novedades', [InstructorController::class, 'filtrarNovedades'])
        ->name('instructor.filtrarNovedades');

    // Rutas básicas para el layout (pueden ser vacías)
    Route::get('/perfil', [InstructorController::class, 'perfil'])
        ->name('instructor.perfil');
    
    
    
    Route::get('/generar-reportes', [InstructorController::class, 'generarReportes'])
        ->name('instructor.generarReportes');
    
});
//----------------------------------------------------------------------------------------------------------------------
// RUTAS DE PRUEBA O EXTRAS (si las necesitas)
//----------------------------------------------------------------------------------------------------------------------


//PARA ACCERDER A APRENDIZ--------

/* Ruta principal - ahora apunta a tu formulario de justificación
Route::get('/', function () {
    return view('layouts.main');
});

Route::get('/asistencia', [AsistenciaController::class, 'consultarAsistencia'])->name('consultarAsistencia');
// Se corrige el nombre de la ruta para que coincida con lo que el formulario busca.



// Ruta para mostrar el formulario de justificación
Route::get('/justificacion', [JustificacionController::class, 'mostrarFormulario'])
    ->name('mostrarJustificacion');

// Ruta para procesar el formulario
Route::post('/radicar-justificacion', [JustificacionController::class, 'guardar'])
    ->name('radicarJustificacion');

// Ruta para descargar evidencias (opcional)
Route::get('/justificacion/descargar/{nombreArchivo}', [JustificacionController::class, 'descargarEvidencia'])
    ->name('descargarEvidencia');

// Ruta principal que usa el controlador
Route::get('/', [JustificacionController::class, 'mostrarFormulario']);

// Ruta alternativa para el formulario
Route::get('/justificacion', [JustificacionController::class, 'mostrarFormulario'])
    ->name('mostrarJustificacion');

// Ruta para estado de justificaciones (sin parámetros)
Route::get('/estado-justificaciones', [EstadoJustificacionController::class, 'mostrarEstado'])
    ->name('estadoJustificaciones');

// Ruta para descargar evidencias
Route::get('/descargar-evidencia/{nombreArchivo}', [EstadoJustificacionController::class, 'descargarEvidencia'])
    ->name('descargarEvidencia');*/

    // -----------------------------------------------------------------------------