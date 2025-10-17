@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Create Election</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('elections.store') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3"></textarea>
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="datetime-local" class="form-control" id="start_date" name="start_date" required>
                </div>
                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="datetime-local" class="form-control" id="end_date" name="end_date" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="upcoming">Upcoming</option>
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="cancelled">Cancelled</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="election_type" class="form-label">Election Type</label>
                    <select class="form-control" id="election_type" name="election_type" required>
                        <option value="general">General</option>
                        <option value="special">Special</option>
                        <option value="by-election">By-election</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="created_by" class="form-label">Created By (Admin)</label>
                    <select class="form-control" id="created_by" name="created_by" required>
                        <option value="">Select Admin</option>
                        @foreach($admins as $admin)
                        <option value="{{ $admin->admin_id }}">{{ $admin->first_name }} {{ $admin->last_name }} ({{ $admin->username }})</option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Create Election</button>
                <a href="{{ route('elections.index') }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
