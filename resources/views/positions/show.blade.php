@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Position Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $position->title }}</h5>
            <p class="card-text"><strong>Description:</strong> {{ $position->description ?: 'No description' }}</p>
            <p class="card-text"><strong>Election:</strong> {{ $position->election->title }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $position->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $position->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('positions.edit', $position) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('positions.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
