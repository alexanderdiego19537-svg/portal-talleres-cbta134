<section class="seccion-encabezado-simple">
    <div class="container">
        <div class="banner-bienvenida">
            <div class="etiqueta-cultura-simple">
                CBTA #134 · Convocatoria Cultural de Día de Muertos
            </div>
            
            <h2 class="titulo-bienvenida">Talleres Culturales: "La Vida y la Muerte en México"</h2>
            
            <p class="desc-bienvenida">
                Consulta los talleres disponibles para el ciclo escolar y realiza tu inscripción.
            </p>

            <!-- Buscador simple por nombre -->
            <form action="{{ route('cursos.index') }}" method="GET" class="form-busqueda-simple">
                @if(request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif

                <input 
                    type="text" 
                    name="q" 
                    class="input-buscar-simple"
                    value="{{ request('q') }}" 
                    placeholder="Buscar taller por nombre..."
                >

                <button type="submit" class="btn-buscar-simple">
                    Buscar
                </button>

                @if(!empty(request('q')) || !empty(request('categoria')))
                    <a href="{{ route('cursos.index') }}" class="btn-limpiar-simple">
                        ✕ Limpiar
                    </a>
                @endif
            </form>
        </div>
    </div>
</section>
