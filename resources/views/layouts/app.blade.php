<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Portal de Talleres — CBTA #134')</title>

    <!-- Estilos CSS cargados directamente sin Vite (Fe de erratas) -->
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <!-- Componente Reutilizable 2: Menú de navegación -->
    <x-menu />

    <!-- Mensajes Flash de confirmación (Criterio 4) -->
    <div class="container" style="margin-top: 1.2rem;">
        @if (session('success'))
            <div class="alert alert-success">
                <span> {{ session('success') }}</span>
                <span style="cursor: pointer; font-weight: bold;" onclick="this.parentElement.remove()">✕</span>
            </div>
        @endif
    </div>

    <!-- Contenido inyectado dinámicamente -->
    <main>
        @yield('content')
    </main>

    <!-- Componente Reutilizable 4: Pie de página -->
    <x-pie-pagina />

    <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>
