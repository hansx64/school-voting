@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Students</h1>
    <a href="{{ route('students.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Create New Student</a>
    <div class="card">
        <div class="card-header">
            Student List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Year Level</th>
                        <th>Department</th>
                        <th>Last Login</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                    <tr>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->username }}</td>
                        <td>{{ $student->first_name }}</td>
                        <td>{{ $student->last_name }}</td>
                        <td>{{ $student->year_level }}</td>
                        <td>{{ $student->department }}</td>
                        <td>{{ $student->last_login ? \Carbon\Carbon::parse($student->last_login)->format('Y-m-d H:i:s') : 'Never' }}</td>
                        <td>{{ \Carbon\Carbon::parse($student->created_at)->format('Y-m-d H:i:s') }}</td>
                        <td>{{ \Carbon\Carbon::parse($student->updated_at)->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('students.show', $student) }}" class="btn btn-sm btn-info" title="View Student"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('students.edit', $student) }}" class="btn btn-sm btn-warning" title="Edit Student"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('students.destroy', $student) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Student"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
