<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Producte;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder {
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Test User',
            'email' => 't@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $this->call([
            CategoriaSeeder::class,
        ]);

        Producte::factory(30)->create();
    }
}
