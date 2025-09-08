@extends('layouts.app')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h2>Positions</h2>
  <a href="{{ route('positions.create') }}" class="btn btn-success">Create Position</a>
</div>

<table class="table table-striped">
  <thead><tr><th>Title</th><th>Description</th><th>Election</th></tr></thead>
  <tbody>
    @foreach($positions as $pos)
      <tr>
        <td>{{ $pos->title ?? ($pos['title'] ?? '—') }}</td>
        <td>{{ $pos->description ?? ($pos['description'] ?? '—') }}</td>
        <td>{{ $pos->election_id ?? ($pos['election_id'] ?? '—') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@endsection
