<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Estudiante;
use App\Models\Curso;

class EstudianteController extends Controller
{
    /**
     * Muestra la lista de estudiantes inscritos (administración de inscripciones).
     */
    public function index()
    {
        $estudiantes = Estudiante::with('curso')->orderBy('id', 'desc')->get();
        return view('estudiantes.index', compact('estudiantes'));
    }

    /**
     * Muestra el formulario de registro de estudiantes
     */
    public function create()
    {
        $cursos = Curso::orderBy('nombre')->get();
        return view('estudiantes.registro', compact('cursos'));
    }

    /**
     * Guarda el nuevo estudiante en la base de datos
     */
    public function store(Request $request)
    {
        // Validación omitida por indicación del docente
        Estudiante::create([
            'nombre'    => $request->input('nombre'),
            'apellido'  => $request->input('apellido'),
            'matricula' => $request->input('matricula'),
            'email'     => $request->input('email'),
            'telefono'  => $request->input('telefono'),
            'curso_id'  => $request->input('curso_id'),
        ]);

        return redirect()->route('estudiantes.index')->with('success', '¡Estudiante registrado y matriculado con éxito!');
    }

    /**
     * Da de baja a un estudiante inscrito.
     */
    public function destroy(Estudiante $estudiante)
    {
        $nombre = $estudiante->nombre . ' ' . $estudiante->apellido;
        $estudiante->delete();

        return redirect()->route('estudiantes.index')->with('success', 'La inscripción de ' . $nombre . ' fue cancelada.');
    }
}
