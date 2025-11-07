@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Votes</h1>
    <a href="{{ route('votes.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Cast New Vote</a>
    <div class="card">
        <div class="card-header">
            Vote List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Election</th>
                        <th>Position</th>
                        <th>Candidate</th>
                        <th>Voter</th>
                        <th>Timestamp</th>
                        <th>IP Address</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($votes as $vote)
                    <tr>
                        <td>{{ $vote->vote_id }}</td>
                        <td>{{ $vote->election->title }}</td>
                        <td>{{ $vote->position->title }}</td>
                        <td>{{ $vote->candidate->student->first_name }} {{ $vote->candidate->student->last_name }}</td>
                        <td>{{ $vote->voter->first_name }} {{ $vote->voter->last_name }}</td>
                        <td>{{ \Carbon\Carbon::parse($vote->timestamp)->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $vote->ip_address }}</td>
                        <td>{{ \Carbon\Carbon::parse($vote->created_at)->format('Y-m-d H:i:s') }}</td>
                        <td>{{ \Carbon\Carbon::parse($vote->updated_at)->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('votes.show', $vote) }}" class="btn btn-sm btn-info" title="View Vote"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('votes.edit', $vote) }}" class="btn btn-sm btn-warning" title="Edit Vote"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('votes.destroy', $vote) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Vote"><i class="fas fa-trash"></i> Delete</button>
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
