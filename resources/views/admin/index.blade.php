@extends('admin.layout')
@section('title', 'Responses')
@section('content')
<header class="bar">
    <h1>RSVP Responses</h1>
    <div style="display:flex;gap:.5rem;flex-wrap:wrap">
        <a class="btn ghost" href="{{ route('home') }}" target="_blank">View site</a>
        <a class="btn" href="{{ route('admin.export') }}">Download CSV</a>
        <form method="POST" action="{{ route('admin.logout') }}">@csrf <button class="btn ghost">Log out</button></form>
    </div>
</header>

@if (session('success')) <div class="flash">{{ session('success') }}</div> @endif

<div class="stats">
    <div class="stat"><b>{{ $stats['headcount'] }}</b><span>Total guests attending</span></div>
    <div class="stat"><b>{{ $stats['yes'] }}</b><span>Replied “yes”</span></div>
    <div class="stat"><b>{{ $stats['no'] }}</b><span>Replied “no”</span></div>
    <div class="stat"><b>{{ $stats['responses'] }}</b><span>Total responses</span></div>
</div>

<div class="scroll">
@if ($rsvps->isEmpty())
    <div class="empty">Wala pang RSVP.</div>
@else
    <table>
        <thead><tr><th>Name</th><th>Attending</th><th>Guests</th><th>Dietary</th><th>Message</th><th>Sent</th><th></th></tr></thead>
        <tbody>
        @foreach ($rsvps as $r)
            <tr>
                <td><strong>{{ $r->name }}</strong>@if($r->email)<br><small>{{ $r->email }}</small>@endif</td>
                <td><span class="tag {{ $r->attending }}">{{ $r->attending === 'yes' ? 'Yes' : 'No' }}</span></td>
                <td>{{ $r->party_size ?? '—' }}</td>
                <td>{{ $r->dietary_needs ?: '—' }}</td>
                <td style="max-width:260px">{{ $r->message ?: '—' }}</td>
                <td><small>{{ $r->created_at->timezone(config('wedding.timezone'))->format('M j, g:i A') }}</small></td>
                <td class="actions">
                    <a class="btn ghost" href="{{ route('admin.edit', $r) }}">Edit</a>
                    <form method="POST" action="{{ route('admin.destroy', $r) }}" onsubmit="return confirm('Delete this RSVP?')">
                        @csrf @method('DELETE') <button class="btn danger">Delete</button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endif
</div>
@endsection
