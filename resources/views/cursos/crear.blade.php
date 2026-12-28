@extends('layouts.app')

@section('title', 'Alta de Curso — CBTA #134')

@section('content')
<div class="container" style="padding: 25px 15px;">
    <div style="text-align: center; margin-bottom: 10px;">
        <h2 style="font-size: 20px; color: #ffffff;">Alta de Nueva Asignatura Cultural</h2>
        <p style="font-size: 13px; color: #d8b4fe;">Registra los datos para almacenarlos en la base de datos de HeidiSQL</p>
    </div>

    <div class="caja-formulario">
        <form action="{{ route('cursos.store') }}" method="POST">
            @csrf

            <div class="grupo-campo">
                <label for="nombre">Nombre de la Asignatura</label>
                <input type="text" id="nombre" name="nombre" class="control-input" placeholder="Ej. Taller de Máscaras y Calaveras de Cartonería" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="grupo-campo">
                    <label for="codigo">Código</label>
                    <input type="text" id="codigo" name="codigo" class="control-input" placeholder="Ej. CUL-102" required>
                </div>

                <div class="grupo-campo">
                    <label for="categoria">Categoría</label>
                    <select id="categoria" name="categoria" class="control-input" required style="background: #12061f;">
                        <option value="Arte y Tradición">Arte y Tradición</option>
                        <option value="Literatura y Memoria">Literatura y Memoria</option>
                        <option value="Gastronomía Ritual">Gastronomía Ritual</option>
                        <option value="Historia y Cosmovisión">Historia y Cosmovisión</option>
                        <option value="Danza y Música">Danza y Música</option>
                    </select>
                </div>
            </div>

            <div class="grupo-campo">
                <label for="docente">Docente Asignado</label>
                <input type="text" id="docente" name="docente" class="control-input" placeholder="Ej. Mtro. Rogelio Flores" required>
            </div>

            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px;">
                <div class="grupo-campo">
                    <label for="creditos">Créditos</label>
                    <input type="number" id="creditos" name="creditos" min="1" max="10" value="4" class="control-input" required>
                </div>

                <div class="grupo-campo">
                    <label for="cupo">Cupo Máximo</label>
                    <input type="number" id="cupo" name="cupo" min="1" max="100" value="25" class="control-input" required>
                </div>
            </div>

            <div class="grupo-campo">
                <label for="descripcion">Descripción y Contenido Temático</label>
                <textarea id="descripcion" name="descripcion" class="control-input" rows="3" placeholder="Descripción de los contenidos del curso..." required></textarea>
            </div>

            <div style="display: flex; gap: 8px; justify-content: flex-end; margin-top: 15px;">
                <a href="{{ route('cursos.index') }}" class="btn btn-secondary">Cancelar</a>
                <button type="submit" class="btn btn-primary">Guardar en Base de Datos</button>
            </div>
        </form>
    </div>
</div>
@endsection
