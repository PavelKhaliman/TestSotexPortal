<?php

namespace Database\Factories\Reports;

use App\Models\Reports\YearlyReport;
use App\Models\Machine;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<YearlyReport>
 */
class YearlyReportFactory extends Factory
{
    protected $model = YearlyReport::class;

    public function definition(): array
    {
        $dataTime = $this->faker->dateTimeBetween('-1 year', 'now');

        return [
            'machine_id' => Machine::factory(),
            'data_time' => $dataTime,
            'complited_works' => $this->faker->paragraph(3),
        ];
    }
}
