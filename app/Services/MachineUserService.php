<?php

namespace App\Services;

use App\Models\MachineUser;
use Illuminate\Support\Facades\DB;

class MachineUserService
{
    public function create(array $data): MachineUser
    {
        $machineUser = MachineUser::create([
            'name' => $data['name'],
            'position' => $data['position'],
            'department' => $data['department'],
        ]);

        $this->syncMachinesWithCategories($machineUser, $data['machine_ids'] ?? [], $data['category_ids'] ?? []);

        return $machineUser;
    }

    public function update(MachineUser $machineUser, array $data): MachineUser
    {
        $machineUser->update([
            'name' => $data['name'],
            'position' => $data['position'],
            'department' => $data['department'],
        ]);

        $this->syncMachinesWithCategories($machineUser, $data['machine_ids'] ?? [], $data['category_ids'] ?? []);

        return $machineUser;
    }

    public function delete(MachineUser $machineUser): void
    {
        $machineUser->machines()->detach();
        $machineUser->delete();
    }

    private function syncMachinesWithCategories(MachineUser $machineUser, array $machineIds, array $categoryIdsByMachine): void
    {
        // Build rows for pivot. One row per selected category; if none selected for a machine – add a null category row
        $rows = [];
        foreach ($machineIds as $machineId) {
            $selected = $categoryIdsByMachine[$machineId] ?? [];
            if (empty($selected)) {
                $rows[] = [
                    'machine_id' => (int) $machineId,
                    'machine_user_id' => (int) $machineUser->id,
                    'access_category_id' => null,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            } else {
                foreach ($selected as $catId) {
                    $rows[] = [
                        'machine_id' => (int) $machineId,
                        'machine_user_id' => (int) $machineUser->id,
                        'access_category_id' => (int) $catId,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ];
                }
            }
        }

        $machineUser->machines()->detach();
        if (!empty($rows)) {
            DB::table('machine_machine_user')->insert($rows);
        }
    }
}


