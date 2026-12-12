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
</div>
@endsection
