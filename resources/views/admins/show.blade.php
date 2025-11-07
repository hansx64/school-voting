@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Admin Details</h1>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $admin->first_name }} {{ $admin->last_name }}</h5>
            <p class="card-text"><strong>Username:</strong> {{ $admin->username }}</p>
            <p class="card-text"><strong>Last Login:</strong> {{ $admin->last_login ? $admin->last_login->format('Y-m-d H:i:s') : 'Never' }}</p>
            <p class="card-text"><strong>Created At:</strong> {{ $admin->created_at->format('Y-m-d H:i:s') }}</p>
            <p class="card-text"><strong>Updated At:</strong> {{ $admin->updated_at->format('Y-m-d H:i:s') }}</p>
            <a href="{{ route('admins.edit', $admin) }}" class="btn btn-primary">Edit</a>
            <a href="{{ route('admins.index') }}" class="btn btn-secondary">Back to List</a>
        </div>
    </div>
</div>
@endsection
