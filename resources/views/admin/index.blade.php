@extends('buyback::layout')
@section('title', 'Buyback Administration')
@section('content')
<div class="panel">
    <h1>Buyback administration</h1>
    <table><thead><tr><th>Request</th><th>User ID</th><th>Location</th><th>Offer</th><th>Status</th><th>Update</th></tr></thead><tbody>
    @forelse($submissions as $submission)
        <tr>
            <td><a href="{{ route('buyback.show', $submission) }}">#{{ $submission->id }}</a></td>
            <td>{{ $submission->user_id }}</td><td>{{ $submission->location }}</td>
            <td>{{ number_format((float)$submission->offer_total, 2) }} ISK</td><td>{{ $submission->status }}</td>
            <td><form method="POST" action="{{ route('buyback.admin.status', $submission) }}">@csrf @method('PATCH')
                <select name="status"><option value="accepted">Accepted</option><option value="paid">Paid</option><option value="rejected">Rejected</option></select>
                <input name="admin_note" placeholder="Admin note">
                <button type="submit">Save</button>
            </form></td>
        </tr>
    @empty<tr><td colspan="6">No requests yet.</td></tr>@endforelse
    </tbody></table>
    {{ $submissions->links() }}
</div>
@endsection
