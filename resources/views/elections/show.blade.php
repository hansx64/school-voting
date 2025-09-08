@extends('layouts.app')
@section('content')
<h2>Election details</h2>

<div class="card">
  <div class="card-body">
    <h5 class="card-title">{{ $election->title ?? '—' }}</h5>
    <p class="card-text">{{ $election->description ?? 'No description' }}</p>
    <p><strong>Type:</strong> {{ $election->election_type ?? '—' }}</p>
    <p><strong>Start:</strong> {{ $election->start_date ?? '—' }}</p>
    <p><strong>End:</strong> {{ $election->end_date ?? '—' }}</p>
    <p><strong>Status:</strong> {{ $election->status ?? '—' }}</p>
  </div>
</div>
@endsection
