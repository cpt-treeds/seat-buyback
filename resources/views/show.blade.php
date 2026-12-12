@extends('buyback::layout')
@section('title', 'Buyback Request')
@section('content')
<div class="panel">
    <p class="muted">REQUEST #{{ $submission->id }} / {{ strtoupper($submission->status) }}</p>
    <h1>Buyback request</h1>
    <div class="row">
        <div><p class="muted">Market value</p><div class="big">{{ number_format((float)$submission->market_total, 2) }} ISK</div></div>
        <div><p class="muted">Your offer ({{ number_format((float)$submission->percentage, 2) }}%)</p><div class="big">{{ number_format((float)$submission->offer_total, 2) }} ISK</div></div>
    </div>
    <p>Location: {{ $submission->location }}</p>
    <p>Contract reference: {{ $submission->contract_reference ?: 'Not supplied' }}</p>
    @if($submission->admin_note)<p>Admin note: {{ $submission->admin_note }}</p>@endif
    <h2>Appraised items</h2>
    <table><thead><tr><th>Item</th><th>Qty</th><th>Unit price</th><th>Total</th></tr></thead><tbody>
    @foreach($submission->items as $item)
        <tr><td>{{ $item['name'] }}</td><td>{{ number_format($item['quantity']) }}</td><td>{{ isset($item['unit_price']) ? number_format($item['unit_price'], 2) : '—' }}</td><td>{{ number_format($item['total_price'], 2) }} ISK</td></tr>
    @endforeach
    </tbody></table>
</div>
@endsection
