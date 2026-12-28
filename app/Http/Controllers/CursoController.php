<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Curso;

class CursoController extends Controller
{
    /**
     * Muestra el catálogo de talleres con filtro opcional de búsqueda y categoría
     */
    public function index(Request $request)
    {
        $busqueda = trim($request->input('q', ''));
        $categoria = trim($request->input('categoria', ''));

        $query = Curso::query();

        // 1. Filtrar por categoría
        if (!empty($categoria) && $categoria !== 'Todas') {
            $query->where('categoria', $categoria);
        }

        // 2. Criterio 7: Búsqueda sencilla por nombre del taller
        if (!empty($busqueda)) {
            $query->where('nombre', 'like', '%' . $busqueda . '%');
        }

        $cursos = $query->orderBy('id', 'asc')->get();
        $totalCursos = Curso::count();
        $categorias = Curso::select('categoria')->distinct()->pluck('categoria');

        return view('cursos.index', compact('cursos', 'busqueda', 'categoria', 'totalCursos', 'categorias'));
    }

    /**
     * Muestra el formulario para dar de alta un nuevo curso
     */
    public function create()
    {
        return view('cursos.crear');
    }

    /**
     * Procesa la inserción del nuevo curso en la base de datos
     */
    public function store(Request $request)
    {
        Curso::create([
            'nombre'      => $request->input('nombre'),
            'codigo'      => $request->input('codigo'),
            'categoria'   => $request->input('categoria'),
            'descripcion' => $request->input('descripcion'),
            'docente'     => $request->input('docente'),
            'cupo'        => $request->input('cupo', 30),
            'creditos'    => $request->input('creditos', 4),
        ]);

        return redirect()->route('cursos.index')->with('success', '¡El taller fue registrado exitosamente en la base de datos!');
    }

    /**
     * Muestra el formulario para editar un curso existente
     */
    public function edit(Curso $curso)
    {
        return view('cursos.editar', compact('curso'));
    }

    /**
     * Actualiza la información del curso en la base de datos
     */
    public function update(Request $request, Curso $curso)
    {
        $curso->update([
            'nombre'      => $request->input('nombre'),
            'codigo'      => $request->input('codigo'),
            'categoria'   => $request->input('categoria'),
            'descripcion' => $request->input('descripcion'),
            'docente'     => $request->input('docente'),
            'cupo'        => $request->input('cupo'),
            'creditos'    => $request->input('creditos'),
        ]);

        return redirect()->route('cursos.index')->with('success', '¡El taller "' . $curso->nombre . '" fue actualizado con éxito!');
    }

    /**
     * Elimina un curso de la base de datos
     */
    public function destroy(Curso $curso)
    {
        $nombre = $curso->nombre;
        $curso->delete();

        return redirect()->route('cursos.index')->with('success', 'El taller "' . $nombre . '" ha sido eliminado de la base de datos.');
    }
}
