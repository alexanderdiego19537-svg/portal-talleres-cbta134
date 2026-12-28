<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Curso extends Model
{
    protected $table = 'cursos';

    protected $fillable = [
        'nombre',
        'codigo',
        'categoria',
        'descripcion',
        'docente',
        'cupo',
        'creditos',
    ];

    /**
     * Relacion: un curso tiene muchos estudiantes inscritos
     */
    public function estudiantes(): HasMany
    {
        return $this->hasMany(Estudiante::class, 'curso_id');
    }
}
