@extends('layouts.app')
@section('content')
<h2>Create Position</h2>

<form method="POST" action="{{ route('positions.store') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control"></textarea>
  </div>
  <div class="mb-3">
    <label class="form-label">Election ID (optional)</label>
    <input name="election_id" class="form-control">
  </div>
  <button class="btn btn-primary">Create</button>
</form>
@endsection
