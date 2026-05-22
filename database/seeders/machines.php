<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class machines extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // make seeder for table machines with department_id, machine_name, machine_code, location, status
        $machines = [
            ['department_id' => 1, 'machine_name' => 'Mixer Line 1', 'machine_code' => 'MX-001', 'location' => 'Area Produksi A', 'status' => 'active'],
            ['department_id' => 1, 'machine_name' => 'Conveyor 2', 'machine_code' => 'CV-002', 'location' => 'Area Produksi B', 'status' => 'active'],
            ['department_id' => 2, 'machine_name' => 'Forklift 1', 'machine_code' => 'FK-001', 'location' => 'Gudang Utama', 'status' => 'active'],
        ];

        foreach ($machines as $machine) {
            \App\Models\machines::create($machine);
        }
    }
}
