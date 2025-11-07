@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Candidates</h1>
    <a href="{{ route('candidates.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Create New Candidate</a>
    <div class="card">
        <div class="card-header">
            Candidate List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Student</th>
                        <th>Position</th>
                        <th>Election</th>
                        <th>Statement</th>
                        <th>Approved</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($candidates as $candidate)
                    <tr>
                        <td>{{ $candidate->candidate_id }}</td>
                        <td>{{ $candidate->student->first_name }} {{ $candidate->student->last_name }}</td>
                        <td>{{ $candidate->position->title }}</td>
                        <td>{{ $candidate->position->election->title }}</td>
                        <td>{{ $candidate->statement ?: 'No statement' }}</td>
                        <td>{{ $candidate->approved ? 'Yes' : 'No' }}</td>
                        <td>{{ $candidate->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $candidate->updated_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('candidates.show', $candidate) }}" class="btn btn-sm btn-info" title="View Candidate"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('candidates.edit', $candidate) }}" class="btn btn-sm btn-warning" title="Edit Candidate"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('candidates.destroy', $candidate) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Candidate"><i class="fas fa-trash"></i> Delete</button>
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
