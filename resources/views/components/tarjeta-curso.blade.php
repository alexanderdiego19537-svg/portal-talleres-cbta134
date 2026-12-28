@props(['curso'])

<div class="expediente-taller">
    <!-- 1. Franja Superior del Expediente: Folio, Especialidad y Créditos -->
    <div class="expediente-cabecera">
        <div class="expediente-folio-grupo">
            <span class="rotulo-folio">CLAVE ESCOLAR:</span>
            <span class="codigo-folio">{{ $curso->codigo }}</span>
            <span class="separador-barra">|</span>
            <span class="categoria-rotulo">{{ $curso->categoria }}</span>
        </div>
        <div class="expediente-creditos">
            Valor Curricular: <strong>{{ $curso->creditos }} Créditos</strong>
        </div>
    </div>

    <!-- 2. Cuerpo del Expediente: Título, Reseña y Tabla de Datos -->
    <div class="expediente-cuerpo">
        <h3 class="expediente-titulo">{{ $curso->nombre }}</h3>
        
        <p class="expediente-descripcion">{{ $curso->descripcion }}</p>

        <div class="expediente-datos-grid">
            <div class="dato-bloque">
                <span class="dato-etiqueta">Catedrático a cargo:</span>
                <span class="dato-texto">{{ $curso->docente }}</span>
            </div>

            <div class="dato-bloque">
                <span class="dato-etiqueta">Cupo total autorizado:</span>
                <span class="dato-texto">{{ $curso->cupo }} lugares</span>
            </div>

            <div class="dato-bloque">
                <span class="dato-etiqueta">Matrícula vigente:</span>
                <span class="dato-texto">
                    <strong>{{ $curso->estudiantes->count() }} alumnos inscritos</strong>
                    @if($curso->cupo > $curso->estudiantes->count())
                        <span class="status-disponible">({{ $curso->cupo - $curso->estudiantes->count() }} vacantes disponibles)</span>
                    @else
                        <span class="status-lleno">(Cupo completo)</span>
                    @endif
                </span>
            </div>
        </div>
    </div>

    <!-- 3. Barra Inferior de Gestión: Vínculo Cultural y Acciones del Sistema -->
    <div class="expediente-pie">
        <div class="expediente-nota-cultura">
            <span>🏵️</span> Convocatoria Cultural · La Vida y la Muerte en México
        </div>

        <div class="expediente-acciones-grupo">
            <a href="{{ route('estudiantes.create', ['curso_id' => $curso->id]) }}" class="btn-inscribir-expediente">
                + Inscribir Alumno
            </a>

            <a href="{{ route('cursos.edit', $curso->id) }}" class="btn-editar-expediente" title="Editar datos del taller">
                Editar
            </a>

            <form action="{{ route('cursos.destroy', $curso->id) }}" method="POST" onsubmit="return confirm('¿Confirmas dar de baja este taller de la base de datos?');" style="display: inline; margin: 0;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn-eliminar-expediente" title="Dar de baja de la base de datos">
                    Eliminar
                </button>
            </form>
        </div>
    </div>
</div>
