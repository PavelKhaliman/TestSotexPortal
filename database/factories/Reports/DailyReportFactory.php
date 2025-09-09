<?php

namespace Database\Factories\Reports;

use App\Models\Reports\DailyReport;
use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DailyReport>
 */
class DailyReportFactory extends Factory
{
    protected $model = DailyReport::class;

    public function definition(): array
    {
        $start = $this->faker->dateTimeBetween('-10 days', 'now');
        $repair = (clone $start)->modify('+' . random_int(1, 6) . ' hours');

        return [
            'number' => $this->faker->numberBetween(1000, 9999),
            'diviation' => $this->faker->sentence(6),
            'elimination' => $this->faker->paragraph(),
            'repair_time' => $repair,
            'date' => $start,
            'downtime' => $this->faker->dateTimeBetween($start, $repair),
            'machine_id' => Machine::factory(),
        ];
    }
}



