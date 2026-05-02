@extends('layouts.app')
@section('content')
<h1>My Event Gift Registry for {{ $event->title }}</h1>
<a href="{{ route('event-owner.gifts.create', $event->id) }}" class="btn btn-primary">Add Gift</a>
@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
<table class="table mt-3">
    <thead>
        <tr>
            <th>Title</th>
            <th>Description</th>
            <th>Target</th>
            <th>Pledged</th>
            <th>Status</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
        @foreach($gifts as $gift)
        <tr>
            <td>{{ $gift->title }}</td>
            <td>{{ $gift->description }}</td>
            <td>{{ $gift->target_amount }}</td>
            <td>{{ $gift->pledged_amount }}</td>
            <td>{{ ucfirst($gift->status) }}</td>
            <td>
                <a href="{{ route('event-owner.gifts.edit', [$event->id, $gift->id]) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('event-owner.gifts.destroy', [$event->id, $gift->id]) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-sm btn-danger" onclick="return confirm('Delete this gift?')">Delete</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection