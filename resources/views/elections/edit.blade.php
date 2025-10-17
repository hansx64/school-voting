@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Election</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('elections.update', $election) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $election->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $election->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="start_date" class="form-label">Start Date</label>
                    <input type="datetime-local" class="form-control" id="start_date" name="start_date" value="{{ $election->start_date->format('Y-m-d\TH:i') }}" required>
                </div>
                <div class="mb-3">
                    <label for="end_date" class="form-label">End Date</label>
                    <input type="datetime-local" class="form-control" id="end_date" name="end_date" value="{{ $election->end_date->format('Y-m-d\TH:i') }}" required>
                </div>
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-control" id="status" name="status" required>
                        <option value="upcoming" {{ $election->status == 'upcoming' ? 'selected' : '' }}>Upcoming</option>
                        <option value="active" {{ $election->status == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="completed" {{ $election->status == 'completed' ? 'selected' : '' }}>Completed</option>
                        <option value="cancelled" {{ $election->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="election_type" class="form-label">Election Type</label>
                    <select class="form-control" id="election_type" name="election_type" required>
                        <option value="general" {{ $election->election_type == 'general' ? 'selected' : '' }}>General</option>
                        <option value="special" {{ $election->election_type == 'special' ? 'selected' : '' }}>Special</option>
                        <option value="by-election" {{ $election->election_type == 'by-election' ? 'selected' : '' }}>By-election</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="created_by" class="form-label">Created By (Admin)</label>
                    <select class="form-control" id="created_by" name="created_by" required>
                        @foreach($admins as $admin)
                        <option value="{{ $admin->admin_id }}" {{ $admin->admin_id == $election->created_by ? 'selected' : '' }}>
                            {{ $admin->first_name }} {{ $admin->last_name }} ({{ $admin->username }})
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Election</button>
                <a href="{{ route('elections.show', $election) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
