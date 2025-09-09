<?php

namespace Database\Factories;

use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Machine>
 */
class MachineFactory extends Factory
{
    protected $model = Machine::class;

    public function definition(): array
    {
        return [
            'line' => $this->faker->randomElement(['Линия 1', 'Линия 2', 'Линия 3']),
            'name_location' => $this->faker->randomElement(['Участок А', 'Участок Б', 'Участок В']),
            'name_machine' => 'Машина ' . $this->faker->bothify('##-??'),
            'factory_number' => (string) $this->faker->numberBetween(10000, 99999),
            'producer' => $this->faker->company(),
            'year_of_manufacture' => $this->faker->numberBetween(2000, (int) date('Y')),
            'commissioning' => $this->faker->numberBetween(2000, (int) date('Y')),
            'technical_data' => $this->faker->sentence(8),
            'count' => $this->faker->numberBetween(1, 5),
            'nuber_location' => (string) $this->faker->numberBetween(1, 100),
            'inventory_number' => $this->faker->numberBetween(100000, 999999),
            'access_category' => $this->faker->randomElement(['A', 'B', 'C']),
            'note' => $this->faker->sentence(),
        ];
    }
}


