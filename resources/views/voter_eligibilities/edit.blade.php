@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Voter Eligibility</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('voter_eligibilities.update', $voterEligibility) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="election_id" class="form-label">Election</label>
                    <select class="form-control" id="election_id" name="election_id" required>
                        @foreach($elections as $election)
                        <option value="{{ $election->election_id }}" {{ $election->election_id == $voterEligibility->election_id ? 'selected' : '' }}>
                            {{ $election->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student</label>
                    <select class="form-control" id="student_id" name="student_id" required>
                        @foreach($students as $student)
                        <option value="{{ $student->student_id }}" {{ $student->student_id == $voterEligibility->student_id ? 'selected' : '' }}>
                            {{ $student->first_name }} {{ $student->last_name }} ({{ $student->username }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="has_voted" class="form-label">Has Voted</label>
                    <select class="form-control" id="has_voted" name="has_voted" required>
                        <option value="0" {{ !$voterEligibility->has_voted ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $voterEligibility->has_voted ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="is_eligible" class="form-label">Is Eligible</label>
                    <select class="form-control" id="is_eligible" name="is_eligible" required>
                        <option value="0" {{ !$voterEligibility->is_eligible ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $voterEligibility->is_eligible ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Voter Eligibility</button>
                <a href="{{ route('voter_eligibilities.show', $voterEligibility) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
