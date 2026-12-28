<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CursoController;
use App\Http\Controllers\EstudianteController;



// Página Principal: Redirige al catálogo de talleres
Route::get('/', [CursoController::class, 'index'])->name('inicio');

// ── CRUD DE TALLERES (ADMINISTRACIÓN ACADÉMICA) ─────────────────
Route::get('/talleres', [CursoController::class, 'index'])->name('cursos.index');
Route::get('/talleres/crear', [CursoController::class, 'create'])->name('cursos.create');
Route::post('/talleres', [CursoController::class, 'store'])->name('cursos.store');
Route::get('/talleres/{curso}/editar', [CursoController::class, 'edit'])->name('cursos.edit');
Route::put('/talleres/{curso}', [CursoController::class, 'update'])->name('cursos.update');
Route::delete('/talleres/{curso}', [CursoController::class, 'destroy'])->name('cursos.destroy');

// ── REGISTRO Y ADMINISTRACIÓN DE ALUMNOS (INSCRIPCIONES) ────────
Route::get('/registro-estudiante', [EstudianteController::class, 'create'])->name('estudiantes.create');
Route::post('/registro-estudiante', [EstudianteController::class, 'store'])->name('estudiantes.store');
Route::get('/inscripciones', [EstudianteController::class, 'index'])->name('estudiantes.index');
Route::delete('/inscripciones/{estudiante}', [EstudianteController::class, 'destroy'])->name('estudiantes.destroy');
