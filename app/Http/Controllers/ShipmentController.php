<?php

namespace App\Http\Controllers;

use App\Models\Shipment;
use Illuminate\Http\Request;

class ShipmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Shipment::query();

        $search = trim((string) $request->query('q', ''));
        if ($search !== '') {
            $query->where('tracking_number', 'like', '%' . $search . '%');
        }

        $shipments = $query
            ->orderByDesc('created_at')
            ->paginate(10)
            ->withQueryString();

        return view('shipments.index', [
            'shipments' => $shipments,
            'search' => $search,
        ]);
    }

    public function show(Shipment $shipment)
    {
        $shipment->load('statusLogs');

        return view('shipments.show', [
            'shipment' => $shipment,
        ]);
    }
}
