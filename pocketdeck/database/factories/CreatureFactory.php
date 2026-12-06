<?php

namespace Database\Factories;

use App\Models\Creature;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Creature>
 */
class CreatureFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'nom' => fake()->unique()->randomElement([
                'Salamandre', 'Phénix', 'Kraken', 'Golem', 'Hydre',
                'Griffon', 'Basilic', 'Chimère', 'Licorne', 'Dragon',
                'Minotaure', 'Sirène', 'Léviathan', 'Cerbère', 'Banshee',
                'Wyverne', 'Spectre', 'Djinn', 'Harpie', 'Centaure',
                'Cockatrice', 'Manticore', 'Yéti', 'Sphinx', 'Pégase',
            ]),
            'type' => fake()->randomElement(Creature::TYPES),
            'point_de_vie' => fake()->numberBetween(20,300),
            'attaque' => fake()->numberBetween(10,200),
            'description' => fake()->randomElement(['Bonjour voici...', 'Caca pipi'])
        ];
    }
}
