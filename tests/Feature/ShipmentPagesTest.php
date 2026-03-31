<?php

use App\Models\Shipment;
use App\Models\StatusLog;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lists shipments with pagination', function () {
    Shipment::factory()->count(15)->create();

    $response = $this->get('/shipments');

    $response->assertOk();
    $response->assertSee('All Shipments');
    $response->assertSee('page=2');
});

it('filters shipments by tracking number', function () {
    $match = Shipment::factory()->create(['tracking_number' => 'TRK-000111']);
    $other = Shipment::factory()->create(['tracking_number' => 'TRK-999999']);

    $response = $this->get('/shipments?q=TRK-000111');

    $response->assertOk();
    $response->assertSee($match->tracking_number);
    $response->assertDontSee($other->tracking_number);
});

it('shows shipment details with ordered timeline', function () {
    $shipment = Shipment::factory()->create(['tracking_number' => 'TRK-123456']);

    StatusLog::factory()->for($shipment)->create([
        'status' => 'Pending',
        'location' => 'Origin',
        'created_at' => now()->subDays(2),
    ]);

    StatusLog::factory()->for($shipment)->create([
        'status' => 'In Transit',
        'location' => 'Hub',
        'created_at' => now()->subDay(),
    ]);

    StatusLog::factory()->for($shipment)->create([
        'status' => 'Delivered',
        'location' => 'Destination',
        'created_at' => now(),
    ]);

    $response = $this->get('/shipments/' . $shipment->id);

    $response->assertOk();
    $response->assertSee($shipment->tracking_number);
    $response->assertSeeInOrder(['Origin', 'Hub', 'Destination']);
});
