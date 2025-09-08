@extends('layouts.app')
@section('content')
<h2>Create Election</h2>

<form method="POST" action="{{ route('elections.store') }}">
  @csrf
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" value="{{ old('title') }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ old('description') }}</textarea>
  </div>
  <div class="row">
    <div class="col">
      <label class="form-label">Start</label>
      <input type="datetime-local" name="start_date" class="form-control" required>
    </div>
    <div class="col">
      <label class="form-label">End</label>
      <input type="datetime-local" name="end_date" class="form-control" required>
    </div>
  </div>
  <div class="mb-3 mt-3">
    <label class="form-label">Type</label>
    <select name="election_type" class="form-select">
      <option value="school">School</option>
      <option value="departmental">Departmental</option>
    </select>
  </div>
  <button class="btn btn-primary">Create</button>
</form>
@endsection
