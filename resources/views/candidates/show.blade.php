@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Candidate Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $candidate->student->first_name }} {{ $candidate->student->last_name }}</h5>
            <p class="card-text"><strong>Position:</strong> {{ $candidate->position->title }}</p>
            <p class="card-text"><strong>Election:</strong> {{ $candidate->position->election->title }}</p>
            <p class="card-text"><strong>Statement:</strong> {{ $candidate->statement ?: 'No statement provided' }}</p>
            <p class="card-text"><strong>Approved:</strong> {{ $candidate->approved ? 'Yes' : 'No' }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $candidate->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $candidate->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('candidates.edit', $candidate) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('candidates.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
