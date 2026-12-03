@extends('admin.layout')
@section('title', 'Login')
@section('content')
<div class="card" style="margin-top:12vh">
    <h1>RSVP Admin</h1>
    <form method="POST" action="{{ route('admin.login.post') }}">
        @csrf
        @error('password') <div class="err" style="margin-top:1rem">{{ $message }}</div> @enderror
        <label for="password">Password</label>
        <input id="password" type="password" name="password" autofocus required>
        <button class="btn" style="margin-top:1.2rem;width:100%">Sign in</button>
    </form>
</div>
@endsection
