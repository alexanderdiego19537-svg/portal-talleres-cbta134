<div align="center">

<img src="public/images/og-preview.jpg" alt="Portal de Talleres Culturales — CBTA #134" width="760" style="border-radius: 14px;" />

# Portal de Talleres Culturales — CBTA #134

**Sistema Web Escolar en Laravel 12 para Gestión de Talleres Culturales e Inscripción de Estudiantes**

![PHP](https://img.shields.io/badge/PHP_8.2+-777BB4?style=for-the-badge&logo=php&logoColor=white)
![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL_%2F_SQLite-4479A1?style=for-the-badge&logo=mysql&logoColor=white)
![MVC](https://img.shields.io/badge/Arquitectura-MVC-0F172A?style=for-the-badge)

</div>

---

## Descripción del Proyecto

**Portal de Talleres Culturales — CBTA #134** es una aplicación web desarrollada con **Laravel 12** enfocada en la administración escolar de talleres artísticos y culturales del plantel (*Cartonería Tradicional, Calaveritas Literarias, Dulces de Alfeñique, Cosmovisión del Mictlán, Grabado estilo Posada y Danza Folklórica*).

Permite consultar la oferta de talleres con filtros por área y búsqueda en servidor, administrar el catálogo completo mediante **CRUD**, e inscribir estudiantes en cada taller con control de matrícula y relación relacional en base de datos.

---

## Funcionalidades Principales

- **Directorio de Talleres Culturales (`CursoController@index`)**:
  - Visualización de talleres en formato de fichas institucionales.
  - Filtrado dinámico por **área cultural** (*Arte y Tradición*, *Literatura y Memoria*, *Gastronomía Ritual*, *Historia y Cosmovisión*, *Danza y Música*).
  - Búsqueda por nombre del taller con estado vacío amigable y accesos rápidos cuando no hay coincidencias.
- **Administración de Talleres — CRUD (`CursoController`)**:
  - Alta de nuevos talleres (`/talleres/crear`) con código único, categoría, docente, cupo, créditos y descripción.
  - Edición (`/talleres/{curso}/editar`) y eliminación de registros existentes.
- **Registro y Padrón de Estudiantes (`EstudianteController`)**:
  - Formulario de inscripción (`/registro-estudiante`) con selección directa de taller disponible.
  - Padrón general de inscripciones (`/inscripciones`) usando carga optimizada `Estudiante::with('curso')` y cancelación de inscripción.
- **Componentes Blade Modulares**:
  - Interfaz construida con componentes reutilizables en `resources/views/components/` (encabezado institucional, navegación, tarjetas de taller y pie de página).
- **Vista Previa Estática (`VISTA_PREVIA.html`)**:
  - Maqueta HTML de referencia rápida para inspeccionar el diseño institucional sin levantar servidor PHP.

---

## Estructura de Base de Datos

- **`cursos`**: `id`, `nombre`, `codigo` (único), `categoria`, `descripcion`, `docente`, `cupo`, `creditos`, `timestamps`.
- **`estudiantes`**: `id`, `nombre`, `apellido`, `matricula` (única), `email`, `telefono`, `curso_id` (FK a `cursos.id` con `onDelete('set null')`), `timestamps`.
- Relaciones Eloquent: `Curso hasMany Estudiante` y `Estudiante belongsTo Curso`.

---

## Instalación Rápida

### Requisitos
- PHP `>= 8.2`
- Composer

### Opción 1: Inicio Rápido con SQLite (Migraciones + Seeder)

```bash
# 1. Clonar el repositorio
git clone https://github.com/alexanderdiego19537-svg/portal-talleres-cbta134.git
cd portal-talleres-cbta134

# 2. Instalar dependencias
composer install

# 3. Configurar entorno
cp .env.example .env
php artisan key:generate

# 4. Crear base SQLite, ejecutar migraciones y cargar los 6 talleres iniciales
touch database/database.sqlite   # En Windows PowerShell: New-Item database\database.sqlite
php artisan migrate --seed

# 5. Iniciar servidor
php artisan serve
```

Abre **`http://127.0.0.1:8000`** en tu navegador.

### Opción 2: Base de Datos MySQL (`portal_talleres.sql`)
1. Importa el archivo `portal_talleres.sql` en MySQL / HeidiSQL / phpMyAdmin (crea la BD `portal_talleres`, tablas y los 6 talleres iniciales).
2. Configura `.env` con `DB_CONNECTION=mysql` y `DB_DATABASE=portal_talleres`.
3. Ejecuta `php artisan serve`.

---

## Pruebas Automatizadas

```bash
php artisan test
```

---

<div align="center">
Desarrollado por <strong>Diego Alexander</strong> · Proyecto Laravel MVC
</div>
