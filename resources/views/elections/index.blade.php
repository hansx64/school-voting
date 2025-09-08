@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Elections</h2>
  <a href="{{ route('elections.create') }}" class="btn btn-success">Create Election</a>
</div>

<table class="table table-striped">
  <thead><tr><th>Title</th><th>Type</th><th>Start</th><th>End</th><th>Status</th><th>Actions</th></tr></thead>
  <tbody>
    @foreach($elections as $election)
      @php
        $id = is_object($election) ? ($election->election_id ?? ($election->id ?? null)) : ($election['election_id'] ?? ($election['id'] ?? null));
      @endphp
      <tr>
        <td>{{ $election->title ?? ($election['title'] ?? '—') }}</td>
        <td>{{ $election->election_type ?? ($election['election_type'] ?? '—') }}</td>
        <td>{{ $election->start_date ?? ($election['start_date'] ?? '—') }}</td>
        <td>{{ $election->end_date ?? ($election['end_date'] ?? '—') }}</td>
        <td>{{ $election->status ?? ($election['status'] ?? '—') }}</td>
        <td>
          @if($id)
            <a href="{{ route('elections.show', $id) }}" class="btn btn-sm btn-primary">View</a>
            <a href="{{ route('elections.edit', $id) }}" class="btn btn-sm btn-warning">Edit</a>
          @else
            —
          @endif
        </td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
