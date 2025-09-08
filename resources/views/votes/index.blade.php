@extends('layouts.app')
@section('content')
<h2>Votes</h2>
@if($votes->count())
<table class="table">
  <thead><tr><th>ID</th><th>Election</th><th>Position</th><th>Candidate</th><th>Voter</th><th>Time</th></tr></thead>
  <tbody>
    @foreach($votes as $v)
      <tr>
        <td>{{ $v->vote_id ?? ($v['vote_id'] ?? '') }}</td>
        <td>{{ $v->election_id ?? ($v['election_id'] ?? '') }}</td>
        <td>{{ $v->position_id ?? ($v['position_id'] ?? '') }}</td>
        <td>{{ $v->candidate_id ?? ($v['candidate_id'] ?? '') }}</td>
        <td>{{ $v->voter_id ?? ($v['voter_id'] ?? '') }}</td>
        <td>{{ $v->timestamp ?? ($v['timestamp'] ?? '') }}</td>
      </tr>
    @endforeach
  </tbody>
</table>
@else
  <p>No votes to show.</p>
@endif
@endsection
