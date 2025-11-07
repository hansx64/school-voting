@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Admins</h1>
    <a href="{{ route('admins.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Create New Admin</a>
    <div class="card">
        <div class="card-header">
            Admin List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Username</th>
                        <th>First Name</th>
                        <th>Last Name</th>
                        <th>Last Login</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($admins as $admin)
                    <tr>
                        <td>{{ $admin->admin_id }}</td>
                        <td>{{ $admin->username }}</td>
                        <td>{{ $admin->first_name }}</td>
                        <td>{{ $admin->last_name }}</td>
                        <td>{{ $admin->last_login ? \Carbon\Carbon::parse($admin->last_login)->format('Y-m-d H:i:s') : 'Never' }}</td>
                        <td>{{ \Carbon\Carbon::parse($admin->created_at)->format('Y-m-d H:i:s') }}</td>
                        <td>{{ \Carbon\Carbon::parse($admin->updated_at)->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('admins.show', $admin) }}" class="btn btn-sm btn-info" title="View Admin"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('admins.edit', $admin) }}" class="btn btn-sm btn-warning" title="Edit Admin"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('admins.destroy', $admin) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Admin"><i class="fas fa-trash"></i> Delete</button>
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
