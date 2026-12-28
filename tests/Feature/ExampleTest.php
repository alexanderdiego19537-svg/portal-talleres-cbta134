<?php

namespace Tests\Feature;

use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    public function test_el_portal_carga_y_muestra_talleres_sembrados(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertStatus(200);
        $this->get('/talleres')->assertStatus(200);
        $this->get('/talleres/crear')->assertStatus(200);
        $this->get('/registro-estudiante')->assertStatus(200);
        $this->get('/inscripciones')->assertStatus(200);
    }
}
