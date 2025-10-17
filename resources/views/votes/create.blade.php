@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Cast Vote</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('votes.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="election_id" class="form-label">Election</label>
                    <select class="form-control" id="election_id" name="election_id" required>
                        <option value="">Select Election</option>
                        @foreach($elections as $election)
                        <option value="{{ $election->election_id }}">{{ $election->title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="position_id" class="form-label">Position</label>
                    <select class="form-control" id="position_id" name="position_id" required>
                        <option value="">Select Position</option>
                        @foreach($positions as $position)
                        <option value="{{ $position->position_id }}">{{ $position->title }} ({{ $position->election->title }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="candidate_id" class="form-label">Candidate</label>
                    <select class="form-control" id="candidate_id" name="candidate_id" required>
                        <option value="">Select Candidate</option>
                        @foreach($candidates as $candidate)
                        <option value="{{ $candidate->candidate_id }}">{{ $candidate->student->first_name }} {{ $candidate->student->last_name }} ({{ $candidate->position->title }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="voter_id" class="form-label">Voter (Student)</label>
                    <select class="form-control" id="voter_id" name="voter_id" required>
                        <option value="">Select Voter</option>
                        @foreach($students as $student)
                        <option value="{{ $student->student_id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->username }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Cast Vote</button>
                <a href="{{ route('votes.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
