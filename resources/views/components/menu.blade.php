<header class="masthead-institucional">
    <!-- Cintillo Superior Institucional -->
    <div class="cintillo-superior">
        <div class="container cintillo-contenido">
            <span>DGETAyCM · SUBSECRETARÍA DE EDUCACIÓN MEDIA SUPERIOR</span>
            <span>SAN FRANCISCO TETLANHOCAN, TLAXCALA</span>
        </div>
    </div>

    <!-- Bloque Central del Portal -->
    <div class="banner-centro">
        <div class="container banner-centro-flex">
            <div class="insignia-escuela">
                <span class="insignia-cbta">CBTA</span>
                <span class="insignia-numero">134</span>
            </div>
            <div class="banner-textos">
                <h1 class="titulo-portal">CONTROL ESCOLAR DE TALLERES CULTURALES</h1>
                <p class="subtitulo-portal">Convocatoria Tradicional: "La Vida y la Muerte en la Cosmovisión Mexicana" · Ciclo 2026</p>
            </div>
        </div>
    </div>

    <!-- Barra de Pestañas de Navegación Centrada -->
    <nav class="barra-navegacion-tabs">
        <div class="container nav-tabs-flex">
            <a href="{{ route('cursos.index') }}" class="nav-tab {{ request()->routeIs('cursos.index') ? 'activa' : '' }}">
                <span class="nav-tab-icono">🏛️</span> Directorio de Talleres
            </a>
            <a href="{{ route('cursos.create') }}" class="nav-tab {{ request()->routeIs('cursos.create') ? 'activa' : '' }}">
                <span class="nav-tab-icono">➕</span> Registrar Nuevo Taller
            </a>
            <a href="{{ route('estudiantes.create') }}" class="nav-tab {{ request()->routeIs('estudiantes.create') ? 'activa' : '' }}">
                <span class="nav-tab-icono">✍️</span> Inscribir Estudiante
            </a>
            <a href="{{ route('estudiantes.index') }}" class="nav-tab {{ request()->routeIs('estudiantes.index') ? 'activa' : '' }}">
                <span class="nav-tab-icono">📋</span> Padrón de Alumnos
            </a>
        </div>
    </nav>
</header>
