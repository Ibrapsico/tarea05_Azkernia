<?php

namespace Database\Seeders;

// - Importamos la clase base Seeder:
use Illuminate\Database\Seeder;
// - Importamos nuestro modelo Post:
use App\Models\Post;

// - Creamos una clase heredada de Seeder:
class PostSeeder extends Seeder
{
    public function run(): void
    {
        // - Generamos 20 posts aleatorios con la función del trait ("HasFacory") que pusimos en el modelo Post:
        Post::factory()->count(20)->create();

    }
}
