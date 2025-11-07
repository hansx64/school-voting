@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Student Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $student->first_name }} {{ $student->last_name }}</h5>
            <p class="card-text"><strong>Username:</strong> {{ $student->username }}</p>
            <p class="card-text"><strong>Year Level:</strong> {{ $student->year_level }}</p>
            <p class="card-text"><strong>Department:</strong> {{ $student->department }}</p>
            <p class="card-text"><strong>Last Login:</strong> {{ $student->last_login ? $student->last_login->format('Y-m-d H:i:s') : 'Never' }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $student->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $student->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('students.edit', $student) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
