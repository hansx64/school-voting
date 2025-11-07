@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Elections</h1>
    <a href="{{ route('elections.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Create New Election</a>
    <div class="card">
        <div class="card-header">
            Election List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Start Date</th>
                        <th>End Date</th>
                        <th>Status</th>
                        <th>Type</th>
                        <th>Created By</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($elections as $election)
                    <tr>
                        <td>{{ $election->election_id }}</td>
                        <td>{{ $election->title }}</td>
                        <td>{{ $election->description ?: 'No description' }}</td>
                        <td>{{ $election->start_date->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $election->end_date->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $election->status }}</td>
                        <td>{{ $election->election_type }}</td>
                        <td>{{ $election->admin->first_name }} {{ $election->admin->last_name }}</td>
                        <td>{{ $election->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $election->updated_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('elections.show', $election) }}" class="btn btn-sm btn-info" title="View Election"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('elections.edit', $election) }}" class="btn btn-sm btn-warning" title="Edit Election"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('elections.destroy', $election) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Election"><i class="fas fa-trash"></i> Delete</button>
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
