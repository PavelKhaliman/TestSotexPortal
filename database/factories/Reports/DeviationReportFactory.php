<?php

namespace Database\Factories\Reports;

use App\Models\Reports\DeviationReport;
use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<DeviationReport>
 */
class DeviationReportFactory extends Factory
{
    protected $model = DeviationReport::class;

    public function definition(): array
    {
        $time = $this->faker->dateTimeBetween('-10 days', 'now');

        return [
            'machine_id' => Machine::factory(),
            'time_deviation' => $time->format('Y-m-d H:i'),
            'deviation' => $this->faker->sentence(6),
            'scheduled_events' => $this->faker->sentence(8),
            'reasons' => $this->faker->sentence(8),
            'eliminations' => $this->faker->sentence(8),
            'corrective_events' => $this->faker->sentence(8),
            'responsible_user' => $this->faker->name(),
            'due_at' => $this->faker->dateTimeBetween('now', '+30 days'),
            'note' => $this->faker->sentence(10),
        ];
    }
}



