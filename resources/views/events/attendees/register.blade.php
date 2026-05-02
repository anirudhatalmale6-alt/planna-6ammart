@extends('layouts.app')
@section('content')
<h1>Register for {{ $event->title }}</h1>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<form action="{{ route('events.attendees.register.store', $event->slug) }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Name</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Email (optional)</label>
        <input type="email" name="email" class="form-control">
    </div>
    <div class="form-group">
        <label>Phone (optional)</label>
        <input type="text" name="phone" class="form-control">
    </div>
    <button type="submit" class="btn btn-success">Register</button>
</form>
@endsection