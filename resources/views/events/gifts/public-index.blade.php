@extends('layouts.app')
@section('content')
<h1>Gift Registry for {{ $event->title }}</h1>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<div class="row">
    @foreach($gifts as $gift)
    <div class="col-md-4 mb-4">
        <div class="card">
            @if($gift->image)
                <img src="{{ asset('storage/'.$gift->image) }}" class="card-img-top" alt="Gift image">
            @endif
            <div class="card-body">
                <h5 class="card-title">{{ $gift->title }}</h5>
                <p class="card-text">{{ $gift->description }}</p>
                <p><strong>Target:</strong> {{ $gift->target_amount }} | <strong>Pledged:</strong> {{ $gift->pledged_amount }}</p>
                <a href="{{ route('events.gifts.contribute', [$event->slug, $gift->id]) }}" class="btn btn-primary">Contribute</a>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endsection