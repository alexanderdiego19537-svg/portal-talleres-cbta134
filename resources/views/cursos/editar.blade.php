@extends('layouts.app')

@section('title', 'Editar Curso — CBTA #134')

@section('content')
<div class="container" style="padding: 25px 15px;">
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="font-size: 20px; color: #ffffff;">Modificar Información de la Materia</h2>
        <p style="font-size: 13px; color: #d8b4fe;">Editando el registro de <strong>{{ $curso->nombre }}</strong></p>
    </div>

    <div class="caja-formulario">
        <form action="{{ route('cursos.update', $curso->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="grupo-campo">
                <label for="nombre">Nombre de la Asignatura</label>
                <input type="text" id="nombre" name="nombre" value="{{ $curso->nombre }}" class="control-input" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="grupo-campo">
                    <label for="codigo">Código</label>
                    <input type="text" id="codigo" name="codigo" value="{{ $curso->codigo }}" class="control-input" required>
                </div>

                <div class="grupo-campo">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" class="control-input" required style="background: #12061f;">
                        <option value="Arte y Tradición" {{ $curso->categoria == 'Arte y Tradición' ? 'selected' : '' }}>Arte y Tradición</option>
                        <option value="Literatura y Memoria" {{ $curso->categoria == 'Literatura y Memoria' ? 'selected' : '' }}>Literatura y Memoria</option>
                        <option value="Gastronomía Ritual" {{ $curso->categoria == 'Gastronomía Ritual' ? 'selected' : '' }}>Gastronomía Ritual</option>
                        <option value="Historia y Cosmovisión" {{ $curso->categoria == 'Historia y Cosmovisión' ? 'selected' : '' }}>Historia y Cosmovisión</option>
                        <option value="Danza y Música" {{ $curso->categoria == 'Danza y Música' ? 'selected' : '' }}>Danza y Música</option>
                    </select>
                </div>
            </div>

            <div class="grupo-campo">
                <label for="docente">Docente Asignado</label>
                <input type="text" id="docente" name="docente" value="{{ $curso->docente }}" class="control-input" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="grupo-campo">
                    <label for="creditos">Créditos</label>
                    <input type="number" id="creditos" name="creditos" value="{{ $curso->creditos }}" min="1" max="10" class="control-input" required>
                </div>

                <div class="grupo-campo">
                    <label for="cupo">Cupo Máximo</label>
                    <input type="number" id="cupo" name="cupo" value="{{ $curso->cupo }}" min="1" max="100" class="control-input" required>
                </div>
            </div>

            <div class="grupo-campo">
                <label for="descripcion">Descripción</label>
                <textarea id="descripcion" name="descripcion" class="control-input" rows="3" required>{{ $curso->descripcion }}</textarea>
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 15px;">
                <a href="{{ route('cursos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Actualizar Cambios</button>
            </div>
        </form>
    </div>
</div>
@endsection
