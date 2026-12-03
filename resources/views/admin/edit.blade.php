@extends('admin.layout')
@section('title', 'Edit RSVP')
@section('content')
<div class="card">
    <h1>Edit RSVP</h1>
    @if ($errors->any()) <div class="err" style="margin-top:1rem">@foreach ($errors->all() as $e)<div>{{ $e }}</div>@endforeach</div> @endif
    <form method="POST" action="{{ route('admin.update', $rsvp) }}">
        @csrf @method('PUT')
        <label>Name</label>
        <input name="name" value="{{ old('name', $rsvp->name) }}" required>
        <label>Email</label>
        <input type="email" name="email" value="{{ old('email', $rsvp->email) }}">
        <label>Attending</label>
        <select name="attending">
            <option value="yes" @selected(old('attending', $rsvp->attending) === 'yes')>Yes</option>
            <option value="no" @selected(old('attending', $rsvp->attending) === 'no')>No</option>
        </select>
        <label>Number of guests</label>
        <input type="number" min="1" max="50" name="party_size" value="{{ old('party_size', $rsvp->party_size) }}">
        <label>Dietary needs</label>
        <input name="dietary_needs" value="{{ old('dietary_needs', $rsvp->dietary_needs) }}">
        <label>Message</label>
        <textarea name="message" rows="3">{{ old('message', $rsvp->message) }}</textarea>
        <div style="display:flex;gap:.5rem;margin-top:1.3rem">
            <button class="btn">Save</button>
            <a class="btn ghost" href="{{ route('admin.index') }}">Cancel</a>
        </div>
    </form>
</div>
@endsection
