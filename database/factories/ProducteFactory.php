<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producte>
 */
class ProducteFactory extends Factory {
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array {
        return [
            "sku" => $this->generateSKU($this->faker->randomElement(Plataforma::cases())),
            "nom" => $this->faker->word(),
            "plataforma" => $this->faker->randomElement(Plataforma::cases()),
            "preu_venda" => $this->faker->randomFloat(2, 10, 100),
            "categoria_id" => Categoria::inRandomOrder()->first()->id,
        ];
    }

    private function generateSKU(Plataforma $plataforma): string {
        $prefix = substr($plataforma->value, 0, 3);
        $numeros = fake()->unique()->numerify('#####');

        return $prefix . '-' . $numeros;
    }
}
