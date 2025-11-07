@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Voter Eligibility Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">Eligibility #{{ $voterEligibility->eligibility_id }}</h5>
            <p class="card-text"><strong>Election:</strong> {{ $voterEligibility->election->title }}</p>
            <p class="card-text"><strong>Student:</strong> {{ $voterEligibility->student->first_name }} {{ $voterEligibility->student->last_name }}</p>
            <p class="card-text"><strong>Has Voted:</strong> {{ $voterEligibility->has_voted ? 'Yes' : 'No' }}</p>
            <p class="card-text"><strong>Is Eligible:</strong> {{ $voterEligibility->is_eligible ? 'Yes' : 'No' }}</p>
            <p class="card-text"><strong>Last Updated:</strong> {{ $voterEligibility->last_updated->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $voterEligibility->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $voterEligibility->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('voter_eligibilities.edit', $voterEligibility) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('voter_eligibilities.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
