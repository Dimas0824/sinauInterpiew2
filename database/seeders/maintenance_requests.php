<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class maintenance_requests extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // make seeder for table maintenance_requests with machine_id, title, priority, satatus, reported_by
        $maintenance_requests = [
            ['machine_id' => 1, 'title' => 'Mixer Line 1 Not Working', 'description' => 'The mixer line 1 is not working properly, it is making strange noises and not mixing the materials well.', 'priority' => 'high', 'status' => 'open', 'reported_by' => 'John Doe', 'reported_at' => now()],
            ['machine_id' => 2, 'title' => 'Conveyor 2 Belt Issue', 'description' => 'The conveyor belt on conveyor 2 is slipping and causing delays in production.', 'priority' => 'medium', 'status' => 'open', 'reported_by' => 'Jane Smith', 'reported_at' => now()],
            ['machine_id' => 3, 'title' => 'Forklift 1 Hydraulic Leak', 'description' => 'Forklift 1 has a hydraulic leak that needs to be fixed to prevent further damage.', 'priority' => 'high', 'status' => 'open', 'reported_by' => 'Mike Johnson', 'reported_at' => now()],
        ];
        foreach ($maintenance_requests as $request) {
            \App\Models\maintenance_requests::create($request);
        }
    }
}
