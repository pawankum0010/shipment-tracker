@extends('layouts.app')

@section('content')
<div class="toolbar">
    <div>
        <h2>Shipment {{ $shipment->tracking_number }}</h2>
        <div class="meta">Created {{ $shipment->created_at->format('M d, Y') }}</div>
    </div>
    <div>
        <a href="{{ url('/shipments') }}">&larr; Back to list</a>
    </div>
</div>

<h3>Sender</h3>
<p>
    <strong>{{ $shipment->sender_name }}</strong><br>
    {{ $shipment->sender_address }}
</p>

<h3>Receiver</h3>
<p>
    <strong>{{ $shipment->receiver_name }}</strong><br>
    {{ $shipment->receiver_address }}<br>
    Destination: {{ $shipment->destination_city }}
</p>

<h3>Status</h3>
<p><span class="badge">{{ $shipment->status }}</span></p>

<h3>Status Timeline</h3>
<div class="timeline">
    @forelse ($shipment->statusLogs as $log)
        <div class="timeline-item">
            <strong>{{ $log->status }}</strong> — {{ $log->location }}<br>
            <span class="meta">{{ $log->created_at->format('M d, Y H:i') }}</span>
        </div>
    @empty
        <div class="timeline-item">No status updates yet.</div>
    @endforelse
</div>
@endsection
