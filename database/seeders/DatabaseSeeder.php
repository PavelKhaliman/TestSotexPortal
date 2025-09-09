<?php

namespace Database\Seeders;

use App\Models\Reports\DailyReport;
use App\Models\AccessCategory;
use App\Models\Machine;
use App\Models\MachineUser;
use App\Models\Reports\DeviationReport;
use App\Models\Reports\YearlyReport;
use App\Models\User;
use App\Models\Task;


// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 3 пользователей
        $users = User::factory()->count(3)->create();

        // 3 задачи (распределим по пользователям)
        foreach (range(0, 2) as $i) {
            Task::factory()->create([
                'user_id' => $users[$i]->id,
            ]);
        }

        DailyReport::factory()->count(15)->create();

        // Access categories
        $categories = collect(['A', 'B', 'C', 'D'])->map(function ($name) {
            return AccessCategory::firstOrCreate(['name' => $name]);
        });

        // Attach random categories to existing machines if any
        Machine::all()->each(function (Machine $machine) use ($categories) {
            $ids = $categories->random(min(2, $categories->count()))->pluck('id')->all();
            $machine->accessCategories()->syncWithoutDetaching($ids);
        });

        MachineUser::factory()->count(15)->create();

        DeviationReport::factory()->count(15)->create();

        YearlyReport::factory()->count(15)->create();
    }
}
