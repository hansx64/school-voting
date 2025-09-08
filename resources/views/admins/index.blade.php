@extends('layouts.app')
@section('content')
<h2>Admins</h2>
<ul class="list-group">
  @foreach($admins as $a)
    <li class="list-group-item">{{ $a->username ?? ($a['username'] ?? '—') }} — {{ $a->first_name ?? ($a['first_name'] ?? '') }} {{ $a->last_name ?? ($a['last_name'] ?? '') }}</li>
  @endforeach
</ul>
@endsection
