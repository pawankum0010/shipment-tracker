@extends('layouts.app')

@section('content')
<div class="page-actions">
    <a href="{{ url('/') }}">Home</a>
</div>

<div class="toolbar">
    <div>
        <h2>All Shipments</h2>
        <div class="meta">Search by tracking number or browse recent shipments.</div>
    </div>
    <form class="search" method="get" action="{{ url('/shipments') }}">
        <input type="search" name="q" value="{{ $search }}" placeholder="Tracking number" />
        <button type="submit">Search</button>
    </form>
</div>

<table>
    <thead>
        <tr>
            <th>Tracking Number</th>
            <th>Receiver</th>
            <th>Destination</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($shipments as $shipment)
            <tr>
                <td><a href="{{ url('/shipments/' . $shipment->id) }}">{{ $shipment->tracking_number }}</a></td>
                <td>{{ $shipment->receiver_name }}</td>
                <td>{{ $shipment->destination_city }}</td>
                <td><span class="badge">{{ $shipment->status }}</span></td>
                <td>{{ $shipment->created_at->format('M d, Y') }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="5">No shipments found. Add some data to get started.</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="pagination">
    {{ $shipments->links('vendor.pagination.custom') }}
</div>
@endsection
