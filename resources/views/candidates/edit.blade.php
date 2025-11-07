@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Candidate</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('candidates.update', $candidate) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student</label>
                    <select class="form-control" id="student_id" name="student_id" required>
                        @foreach($students as $student)
                        <option value="{{ $student->student_id }}" {{ $student->student_id == $candidate->student_id ? 'selected' : '' }}>
                            {{ $student->first_name }} {{ $student->last_name }} ({{ $student->username }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="position_id" class="form-label">Position</label>
                    <select class="form-control" id="position_id" name="position_id" required>
                        @foreach($positions as $position)
                        <option value="{{ $position->position_id }}" {{ $position->position_id == $candidate->position_id ? 'selected' : '' }}>
                            {{ $position->title }} ({{ $position->election->title }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label for="statement" class="form-label">Statement</label>
                    <textarea class="form-control" id="statement" name="statement" rows="4">{{ $candidate->statement }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="approved" class="form-label">Approved</label>
                    <select class="form-control" id="approved" name="approved" required>
                        <option value="0" {{ !$candidate->approved ? 'selected' : '' }}>No</option>
                        <option value="1" {{ $candidate->approved ? 'selected' : '' }}>Yes</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Candidate</button>
                <a href="{{ route('candidates.show', $candidate) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
