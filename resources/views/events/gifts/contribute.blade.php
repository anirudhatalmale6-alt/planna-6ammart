@extends('layouts.app')
@section('content')
<h1>Contribute to {{ $gift->title }}</h1>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<form action="{{ route('events.gifts.contribute.store', [$event->slug, $gift->id]) }}" method="POST">
    @csrf
    <div class="form-group">
        <label>Your Name</label>
        <input type="text" name="contributor_name" class="form-control" required>
    </div>
    <div class="form-group">
        <label>Email (optional)</label>
        <input type="email" name="contributor_email" class="form-control">
    </div>
    <div class="form-group">
        <label>Amount</label>
        <input type="number" name="amount" class="form-control" min="1" required>
    </div>
    <div class="form-group">
        <label>Note (optional)</label>
        <textarea name="note" class="form-control"></textarea>
    </div>
    <button type="submit" class="btn btn-success">Contribute</button>
</form>
@endsection