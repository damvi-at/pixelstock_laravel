<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder {
    /**
     * Run the database seeds.
     */
    public function run(): void {
        $categories = [
            "Action",
            "RPG",
            "Adventure",
            "Simulation",
            "Strategy",
        ];

        foreach ($categories as $category) {
            Categoria::firstOrCreate(["nom" => $category]);
        }
    }
}
