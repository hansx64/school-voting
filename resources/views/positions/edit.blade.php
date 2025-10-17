@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Edit Position</h1>
    <div class="card">
        <div class="card-body">
            <form action="{{ route('positions.update', $position) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="mb-3">
                    <label for="title" class="form-label">Title</label>
                    <input type="text" class="form-control" id="title" name="title" value="{{ $position->title }}" required>
                </div>
                <div class="mb-3">
                    <label for="description" class="form-label">Description</label>
                    <textarea class="form-control" id="description" name="description" rows="3">{{ $position->description }}</textarea>
                </div>
                <div class="mb-3">
                    <label for="election_id" class="form-label">Election</label>
                    <select class="form-control" id="election_id" name="election_id" required>
                        @foreach($elections as $election)
                        <option value="{{ $election->election_id }}" {{ $election->election_id == $position->election_id ? 'selected' : '' }}>
                            {{ $election->title }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Update Position</button>
                <a href="{{ route('positions.show', $position) }}" class="btn btn-secondary">Cancel</a>
            </form>
        </div>
    </div>
</div>
@endsection
