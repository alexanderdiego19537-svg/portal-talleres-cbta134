@extends('layouts.app')

@section('title', 'Directorio de Talleres — CBTA #134')

@section('content')

    <!-- Componente 1: Encabezado con información escolar y buscador -->
    <x-encabezado />

    <!-- Directorio Oficial de Talleres Culturales -->
    <section class="container seccion-directorio">
        <div class="directorio-header-fila">
            <div>
                <h2 class="directorio-titulo">Directorio de Talleres Convocados</h2>
                <p class="directorio-subtitulo">Consulta de materias registradas para la preservación de la tradición en el plantel</p>
            </div>

            <div>
                <a href="{{ route('cursos.create') }}" class="btn-nuevo-taller-top">
                    + Registrar Nuevo Taller
                </a>
            </div>
        </div>

        <!-- Filtros Rápidos por Categoría -->
        <div class="directorio-filtros-chips">
            <span class="chip-label">Filtrar por Área:</span>
            <a href="{{ route('cursos.index') }}" 
               class="chip-filtro {{ empty($categoria) && empty($busqueda) ? 'chip-activo' : '' }}">
                Todas las áreas ({{ $totalCursos }})
            </a>
            @if(isset($categorias) && $categorias->count() > 0)
                @foreach($categorias as $cat)
                    <a href="{{ route('cursos.index', ['categoria' => $cat]) }}" 
                       class="chip-filtro {{ $categoria == $cat ? 'chip-activo' : '' }}">
                        {{ $cat }}
                    </a>
                @endforeach
            @endif
        </div>

        <!-- Alerta de filtro de búsqueda activo -->
        @if(!empty($busqueda) || !empty($categoria))
            <div class="alerta-filtro-activo">
                <div>
                    Filtro aplicado: 
                    @if(!empty($busqueda))
                        <strong>"{{ $busqueda }}"</strong>
                    @endif
                    @if(!empty($categoria))
                        en <strong>"{{ $categoria }}"</strong>
                    @endif
                    — ({{ $cursos->count() }} resultados encontrados)
                </div>
                <a href="{{ route('cursos.index') }}" class="btn-limpiar-filtro">
                    ✕ Ver todos los talleres
                </a>
            </div>
        @endif

        <!-- Criterio 7: Mensaje cuando NO hay resultados -->
        @if($cursos->isEmpty())
            <div class="panel-sin-resultados">
                <h3 class="sin-res-titulo">No se encontraron talleres con esos criterios</h3>
                <p class="sin-res-desc">
                    No existen registros para "{{ $busqueda ?: $categoria }}". Puedes intentar con otro término o agregar el taller al catálogo.
                </p>
                <div class="sin-res-botones">
                    <a href="{{ route('cursos.index') }}" class="btn-accion-secundaria">Ver todo el catálogo</a>
                    <a href="{{ route('cursos.create') }}" class="btn-inscribir-expediente">+ Dar de alta taller</a>
                </div>
            </div>
        @else
            <!-- Componente 3: Expedientes Escolares de Cada Taller -->
            <div class="lista-expedientes">
                @foreach ($cursos as $curso)
                    <x-tarjeta-curso :curso="$curso" />
                @endforeach
            </div>
        @endif
    </section>

@endsection
