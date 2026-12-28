@extends('layouts.app')

@section('title', 'Registro de Alumnos — CBTA #134')

@section('content')
<div class="container" style="padding: 25px 15px;">
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="font-size: 20px; color: #ffffff;">Ficha de Inscripción Escolar</h2>
        <p style="font-size: 13px; color: #d8b4fe;">Matricula al estudiante en el curso cultural correspondiente</p>
    </div>

    <div class="caja-formulario">
        <form action="{{ route('estudiantes.store') }}" method="POST">
            @csrf

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="grupo-campo">
                    <label for="nombre">Nombre(s) del Alumno</label>
                    <input type="text" id="nombre" name="nombre" class="control-input" placeholder="Ej. Sara / Josué" required>
                </div>

                <div class="grupo-campo">
                    <label for="apellido">Apellidos</label>
                    <input type="text" id="apellido" name="apellido" class="control-input" placeholder="Ej. Hernández Cuahutle" required>
                </div>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="grupo-campo">
                    <label for="matricula">Matrícula Escolar</label>
                    <input type="text" id="matricula" name="matricula" class="control-input" placeholder="Ej. CBTA-2026-105" required>
                </div>

                <div class="grupo-campo">
                    <label for="email">Correo Institucional</label>
                    <input type="email" id="email" name="email" class="control-input" placeholder="alumno@cbta134.edu.mx" required>
                </div>
            </div>

            <div class="grupo-campo">
                <label for="telefono">Teléfono de Contacto (Opcional)</label>
                <input type="tel" id="telefono" name="telefono" class="control-input" placeholder="Ej. 246-000-0000">
            </div>

            <div class="grupo-campo">
                <label for="curso_id">Asignatura a Cursar</label>
                <select id="curso_id" name="curso_id" class="control-input" required style="background: #12061f;">
                    <option value="">-- Selecciona una materia disponible --</option>
                    @foreach($cursos as $c)
                        <option value="{{ $c->id }}" {{ request('curso_id') == $c->id ? 'selected' : '' }}>
                            [{{ $c->codigo }}] {{ $c->nombre }} — Prof. {{ $c->docente }} ({{ $c->creditos }} Créditos)
                        </option>
                    @endforeach
                </select>
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 15px;">
                <a href="{{ route('cursos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Registrar Alumno</button>
            </div>
        </form>
    </div>
</div>
@endsection
