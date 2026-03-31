<?php

namespace Database\Seeders;

use App\Enums\ShipmentStatus;
use App\Models\Shipment;
use App\Models\StatusLog;
use Illuminate\Database\Seeder;

class ShipmentSeeder extends Seeder
{
    public function run(): void
    {
        Shipment::factory()
            ->count(500)
            ->create()
            ->each(function (Shipment $shipment) {
                $allStatuses = ShipmentStatus::values();
                $statusCount = random_int(1, count($allStatuses));
                $timelineStatuses = array_slice($allStatuses, 0, $statusCount);

                $timestamp = now()
                    ->subDays(random_int(1, 10))
                    ->subHours(random_int(0, 23));

                $latestStatus = null;

                foreach ($timelineStatuses as $status) {
                    StatusLog::factory()
                        ->for($shipment)
                        ->create([
                            'status' => $status,
                            'created_at' => $timestamp,
                            'updated_at' => $timestamp,
                        ]);

                    $latestStatus = $status;
                    $timestamp = $timestamp->copy()->addHours(random_int(6, 24));
                }

                if ($latestStatus) {
                    $shipment->update(['status' => $latestStatus]);
                }
            });
    }
}
