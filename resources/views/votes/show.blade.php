@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Vote Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Vote #{{ $vote->vote_id }}</h5>
            <p class="card-text"><strong>Election:</strong> {{ $vote->election->title }}</p>
            <p class="card-text"><strong>Position:</strong> {{ $vote->position->title }}</p>
            <p class="card-text"><strong>Candidate:</strong> {{ $vote->candidate->student->first_name }} {{ $vote->candidate->student->last_name }}</p>
            <p class="card-text"><strong>Voter:</strong> {{ $vote->voter->first_name }} {{ $vote->voter->last_name }}</p>
            <p class="card-text"><strong>Timestamp:</strong> {{ $vote->timestamp->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>IP Address:</strong> {{ $vote->ip_address }}</p>
            <a href="{{ route('votes.edit', $vote) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('votes.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
