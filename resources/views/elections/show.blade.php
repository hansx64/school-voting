@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Election Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $election->title }}</h5>
            <p class="card-text"><strong>Description:</strong> {{ $election->description ?: 'No description' }}</p>
            <p class="card-text"><strong>Start Date:</strong> {{ $election->start_date->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>End Date:</strong> {{ $election->end_date->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Status:</strong> {{ $election->status }}</p>
            <p class="card-text"><strong>Election Type:</strong> {{ $election->election_type }}</p>
            <p class="card-text"><strong>Created By:</strong> {{ $election->admin->first_name }} {{ $election->admin->last_name }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $election->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $election->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('elections.edit', $election) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('elections.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
