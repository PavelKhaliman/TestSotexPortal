<?php

namespace Database\Factories;

use App\Models\MachineUser;
use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<MachineUser>
 */
class MachineUserFactory extends Factory
{
    protected $model = MachineUser::class;

    public function definition(): array
    {
        return [
            'name' => $this->faker->randomElement(['Халиман Павел', 'Шуев Сергей', 'Козерод Кирилл', 'Киселик Алексей']),
            'position' => $this->faker->randomElement(['Механик', 'Наладчик', 'Аппаратчик', 'Электроник']),
            'department' => $this->faker->randomElement(['ОГМ', 'СГИ', 'ПИП', 'ОАиД']),
            'machine_id' => Machine::factory(),
        ];
    }
}


