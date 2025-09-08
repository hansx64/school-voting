@extends('layouts.app')
@section('content')
<h2>Students</h2>
<ul class="list-group">
  @foreach($students as $s)
    <li class="list-group-item">{{ $s->username ?? ($s['username'] ?? '—') }} — {{ $s->first_name ?? ($s['first_name'] ?? '') }} {{ $s->last_name ?? ($s['last_name'] ?? '') }}</li>
  @endforeach
</ul>
@endsection
