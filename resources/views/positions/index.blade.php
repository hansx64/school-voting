@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Positions</h1>
    <a href="{{ route('positions.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Create New Position</a>
    <div class="card">
        <div class="card-header">
            Position List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Election</th>
                        <th>Title</th>
                        <th>Description</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($positions as $position)
                    <tr>
                        <td>{{ $position->position_id }}</td>
                        <td>{{ $position->election->title }}</td>
                        <td>{{ $position->title }}</td>
                        <td>{{ $position->description ?: 'No description' }}</td>
                        <td>{{ $position->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $position->updated_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('positions.show', $position) }}" class="btn btn-sm btn-info" title="View Position"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('positions.edit', $position) }}" class="btn btn-sm btn-warning" title="Edit Position"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('positions.destroy', $position) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Position"><i class="fas fa-trash"></i> Delete</button>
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
