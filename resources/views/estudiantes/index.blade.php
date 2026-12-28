@extends('layouts.app')

@section('title', 'Lista de Inscripciones — CBTA #134')

@section('content')
<div class="container" style="padding: 25px 15px;">
    <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 10px; margin-bottom: 15px;">
        <div>
            <h2 style="font-size: 20px; color: #ffffff;">Control Escolar de Alumnos Matriculados</h2>
            <p style="font-size: 13px; color: #d8b4fe;">Registros almacenados en la base de datos de HeidiSQL</p>
        </div>

        <div>
            <a href="{{ route('estudiantes.create') }}" class="btn btn-primary btn-sm">
                + Nueva Inscripción
            </a>
        </div>
    </div>

    @if($estudiantes->isEmpty())
        <div style="background-color: #1e0d30; border: 1px dashed #4c1d95; border-radius: 6px; padding: 35px 20px; text-align: center; margin: 20px 0;">
            <h3 style="font-size: 17px; color: #ffffff; margin-bottom: 8px;">No hay alumnos registrados todavía</h3>
            <p style="color: #d8b4fe; font-size: 13px; margin-bottom: 15px;">
                Utiliza el formulario de inscripción para registrar al primer estudiante.
            </p>
            <a href="{{ route('estudiantes.create') }}" class="btn btn-primary btn-sm">
                Inscribir Alumno
            </a>
        </div>
    @else
        <div style="overflow-x: auto;">
            <table class="tabla-inscripciones">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Matrícula</th>
                        <th>Nombre del Alumno</th>
                        <th>Correo Institucional</th>
                        <th>Materia Inscrita</th>
                        <th>Docente</th>
                        <th style="text-align: right;">Acción</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estudiantes as $est)
                        <tr>
                            <td style="font-weight: bold; color: #f59e0b;">#{{ $est->id }}</td>
                            <td>{{ $est->matricula }}</td>
                            <td><strong>{{ $est->nombre }} {{ $est->apellido }}</strong></td>
                            <td>
                                <div>{{ $est->email }}</div>
                                @if($est->telefono)
                                    <small style="color: #c084fc;">{{ $est->telefono }}</small>
                                @endif
                            </td>
                            <td>
                                @if($est->curso)
                                    <span class="tag-codigo">{{ $est->curso->codigo }}</span>
                                    <span>{{ $est->curso->nombre }}</span>
                                @else
                                    <span style="color: #94a3b8; font-style: italic;">Sin materia asignada</span>
                                @endif
                            </td>
                            <td>{{ $est->curso ? $est->curso->docente : '—' }}</td>
                            <td style="text-align: right;">
                                <form action="{{ route('estudiantes.destroy', $est->id) }}" method="POST" onsubmit="return confirm('¿Dar de baja a este alumno?');" style="display: inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">
                                        Dar de baja
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
