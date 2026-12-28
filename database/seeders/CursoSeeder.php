<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Curso;

class CursoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $talleres = [
            [
                'nombre' => 'Taller de Cartonería Tradicional y Calacas Bailarinas',
                'codigo' => 'CART-101',
                'categoria' => 'Arte y Tradición',
                'descripcion' => 'Aprende las técnicas tradicionales de moldeado con engrudo, papel periódico y pintura acrílica para dar vida a calacas festivas.',
                'docente' => 'Mtro. Rogelio Flores',
                'cupo' => 25,
                'creditos' => 4,
            ],
            [
                'nombre' => 'Creación Poética y Calaveritas Literarias Mexicanas',
                'codigo' => 'LIT-204',
                'categoria' => 'Literatura y Memoria',
                'descripcion' => 'Métrica, rima festiva e ironía mexicana para componer versos tradicionales dedicados a personajes de la comunidad.',
                'docente' => 'Lic. Araceli Cuahutle',
                'cupo' => 30,
                'creditos' => 3,
            ],
            [
                'nombre' => 'Elaboración de Dulces de Alfeñique y Pan de Muerto Artesanal',
                'codigo' => 'GAST-302',
                'categoria' => 'Gastronomía Ritual',
                'descripcion' => 'Preparación de figuras de azúcar glas, calaveritas de chocolate y amasado tradicional con azahar para la ofrenda.',
                'docente' => 'Chef Marilú Tlaxcala',
                'cupo' => 20,
                'creditos' => 5,
            ],
            [
                'nombre' => 'Cosmovisión del Mictlán y Niveles del Altar Prehispánico',
                'codigo' => 'HIST-105',
                'categoria' => 'Historia y Cosmovisión',
                'descripcion' => 'Estudio antropológico del viaje de las almas a través de los nueve planos del Mictlán y significado ritual de cada elemento.',
                'docente' => 'Dr. Fernando Xochitiotzin',
                'cupo' => 35,
                'creditos' => 4,
            ],
            [
                'nombre' => 'Grabado en Linóleo y Estampado al Estilo Posada',
                'codigo' => 'ARTE-203',
                'categoria' => 'Arte y Tradición',
                'descripcion' => 'Técnica de grabado e impresión manual inspirada en el legado gráfico de José Guadalupe Posada y la Catrina.',
                'docente' => 'Lic. Xóchitl Morales',
                'cupo' => 20,
                'creditos' => 4,
            ],
            [
                'nombre' => 'Danza Folklórica y Sonidos Rituales del Día de Muertos',
                'codigo' => 'DANZ-106',
                'categoria' => 'Danza y Música',
                'descripcion' => 'Montaje coreográfico de danzas tradicionales mexicanas con percusiones y sones jarochos y huastecos.',
                'docente' => 'Prof. Raúl Méndez',
                'cupo' => 25,
                'creditos' => 3,
            ],
        ];

        foreach ($talleres as $t) {
            Curso::firstOrCreate(['codigo' => $t['codigo']], $t);
        }
    }
}
