<?php

namespace Database\Seeders;

use App\Models\departmens;
use Illuminate\Database\Seeder;

class Departemens extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // make data seeeder for table departemens with name and code
        $departemens = [
            ['name' => 'Production', 'code' => 'PROD'],
            ['name' => 'Warehouse', 'code' => 'WH'],
            ['name' => 'Quality Control', 'code' => 'QC'],
            ['name' => 'Engineering', 'code' => 'ENG'],
        ];

        foreach ($departemens as $departemen) {
            departmens::create($departemen);
        }
    }
}
