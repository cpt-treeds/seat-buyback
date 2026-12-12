@extends('buyback::layout')
@section('title', 'Corporation Buyback')
@section('content')
<div class="panel">
    <p class="muted">CORPORATION SERVICES / BUYBACK</p>
    <h1>Item Buyback</h1>
    <p class="muted">Paste your inventory or contract item list. Janice will appraise the items and calculate your offer.</p>
    <form method="POST" action="{{ route('buyback.store') }}">
        @csrf
        <label for="location">Buyback location</label>
        <select id="location" name="location" required>
            @foreach($locations as $key => $location)
                <option value="{{ $key }}" @selected(old('location', config('buyback.default_location')) === $key)>{{ $location['label'] ?? $key }}</option>
            @endforeach
        </select>
        <label for="items">Items (EVE inventory / contract format)</label>
        <textarea id="items" name="items" required placeholder="Item name&#9;Quantity&#10;Tritanium&#9;100000">{{ old('items') }}</textarea>
        <label for="contract_reference">Contract reference (optional)</label>
        <input id="contract_reference" name="contract_reference" value="{{ old('contract_reference') }}" placeholder="Contract link or in-game contract ID">
        <p class="muted">Configured buyback rate: {{ number_format($percentage, 2) }}% of Janice appraisal. Final offer is subject to admin review.</p>
        <button type="submit">Appraise &amp; submit request</button>
    </form>
    @if(in_array((int) auth()->id(), config('buyback.admin_user_ids', []), true))
        <p><a href="{{ route('buyback.admin.index') }}">Open buyback administration →</a></p>
    @endif
</div>
<div class="panel">
    <h2>Your recent requests</h2>
    <table><thead><tr><th>Request</th><th>Submitted</th><th>Location</th><th>Offer</th><th>Status</th></tr></thead><tbody>
    @forelse($submissions as $submission)
        <tr>
            <td><a href="{{ route('buyback.show', $submission) }}">#{{ $submission->id }}</a></td>
            <td>{{ $submission->created_at->format('Y-m-d H:i') }}</td>
            <td>{{ $submission->location }}</td>
            <td>{{ number_format((float) $submission->offer_total, 2) }} ISK</td>
            <td>{{ ucfirst($submission->status) }}</td>
        </tr>
    @empty
        <tr><td colspan="5" class="muted">You have not submitted any buyback requests yet.</td></tr>
    @endforelse
    </tbody></table>
    {{ $submissions->links() }}
</div>
@endsection
