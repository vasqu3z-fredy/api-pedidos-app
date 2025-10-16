<?php

namespace Database\Factories;

use App\Models\Usuario;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'producto'   => $this->faker->randomElement(['Teclado', 'Mouse', 'Monitor', 'Laptop', 'Audífonos']),
            'cantidad'   => $this->faker->numberBetween(1, 5),
            'total'      => $this->faker->randomFloat(2, 50, 400),
            'id_usuario' => Usuario::factory(), // crea un usuario si no se pasa uno
        ];
    }
}
