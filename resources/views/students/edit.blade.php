@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Student</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('students.update', $student) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" class="form-control" id="username" name="username" value="{{ $student->username }}" required>
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password (leave blank to keep current)</label>
                    <input type="password" class="form-control" id="password" name="password">
                </div>
                <div class="mb-3">
                    <label for="first_name" class="form-label">First Name</label>
                    <input type="text" class="form-control" id="first_name" name="first_name" value="{{ $student->first_name }}" required>
                </div>
                <div class="mb-3">
                    <label for="last_name" class="form-label">Last Name</label>
                    <input type="text" class="form-control" id="last_name" name="last_name" value="{{ $student->last_name }}" required>
                </div>
                <div class="mb-3">
                    <label for="year_level" class="form-label">Year Level</label>
                    <select class="form-control" id="year_level" name="year_level" required>
                        <option value="1" {{ $student->year_level == 1 ? 'selected' : '' }}>1st Year</option>
                        <option value="2" {{ $student->year_level == 2 ? 'selected' : '' }}>2nd Year</option>
                        <option value="3" {{ $student->year_level == 3 ? 'selected' : '' }}>3rd Year</option>
                        <option value="4" {{ $student->year_level == 4 ? 'selected' : '' }}>4th Year</option>
                        <option value="5" {{ $student->year_level == 5 ? 'selected' : '' }}>5th Year</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="department" class="form-label">Department</label>
                    <input type="text" class="form-control" id="department" name="department" value="{{ $student->department }}" required>
                </div>
                <button type="submit" class="btn btn-primary">Update Student</button>
                <a href="{{ route('students.show', $student) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
