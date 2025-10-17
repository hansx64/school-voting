@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Create Candidate</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('candidates.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="student_id" class="form-label">Student</label>
                    <select class="form-control" id="student_id" name="student_id" required>
                        <option value="">Select Student</option>
                        @foreach($students as $student)
                        <option value="{{ $student->student_id }}">{{ $student->first_name }} {{ $student->last_name }} ({{ $student->username }})</option>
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
                    <label for="statement" class="form-label">Statement</label>
                    <textarea class="form-control" id="statement" name="statement" rows="4" placeholder="Optional campaign statement"></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Create Candidate</button>
                <a href="{{ route('candidates.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
