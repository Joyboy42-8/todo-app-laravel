<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Tache>
 */
class TacheFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "titre" => fake()->sentence(),
            "description" => fake()->text(),
            "priorite" => fake()->randomElement(["basse", "moyenne", "haute"]),
            "deadline" => fake()->dateTimeBetween("now", "+7days"),
        ];
    }
}
