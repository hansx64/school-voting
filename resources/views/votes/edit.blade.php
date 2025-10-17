@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Vote</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('votes.update', $vote) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="election_id" class="form-label">Election</label>
                    <select class="form-control" id="election_id" name="election_id" required>
                        @foreach($elections as $election)
                        <option value="{{ $election->election_id }}" {{ $election->election_id == $vote->election_id ? 'selected' : '' }}>
                            {{ $election->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="position_id" class="form-label">Position</label>
                    <select class="form-control" id="position_id" name="position_id" required>
                        @foreach($positions as $position)
                        <option value="{{ $position->position_id }}" {{ $position->position_id == $vote->position_id ? 'selected' : '' }}>
                            {{ $position->title }} ({{ $position->election->title }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="candidate_id" class="form-label">Candidate</label>
                    <select class="form-control" id="candidate_id" name="candidate_id" required>
                        @foreach($candidates as $candidate)
                        <option value="{{ $candidate->candidate_id }}" {{ $candidate->candidate_id == $vote->candidate_id ? 'selected' : '' }}>
                            {{ $candidate->student->first_name }} {{ $candidate->student->last_name }} ({{ $candidate->position->title }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="voter_id" class="form-label">Voter (Student)</label>
                    <select class="form-control" id="voter_id" name="voter_id" required>
                        @foreach($students as $student)
                        <option value="{{ $student->student_id }}" {{ $student->student_id == $vote->voter_id ? 'selected' : '' }}>
                            {{ $student->first_name }} {{ $student->last_name }} ({{ $student->username }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Vote</button>
                <a href="{{ route('votes.show', $vote) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
