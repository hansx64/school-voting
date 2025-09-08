@extends('layouts.app')
@section('content')
<h2>Edit Election</h2>

<form method="POST" action="{{ route('elections.update', $election->election_id ?? ($election->id ?? 0)) }}">
  @csrf
  @method('PUT')
  <div class="mb-3">
    <label class="form-label">Title</label>
    <input name="title" class="form-control" value="{{ $election->title ?? '' }}" required>
  </div>
  <div class="mb-3">
    <label class="form-label">Description</label>
    <textarea name="description" class="form-control">{{ $election->description ?? '' }}</textarea>
  </div>
  <div class="row">
    <div class="col">
      <label class="form-label">Start</label>
      <input type="datetime-local" name="start_date" class="form-control" value="{{ \Carbon\Carbon::parse($election->start_date ?? now())->format('Y-m-d\TH:i') }}" required>
    </div>
    <div class="col">
      <label class="form-label">End</label>
      <input type="datetime-local" name="end_date" class="form-control" value="{{ \Carbon\Carbon::parse($election->end_date ?? now()->addDay())->format('Y-m-d\TH:i') }}" required>
    </div>
  </div>
  <div class="mb-3 mt-3">
    <label class="form-label">Type</label>
    <select name="election_type" class="form-select">
      <option value="school" {{ (isset($election->election_type) && $election->election_type=='school') ? 'selected' : '' }}>School</option>
      <option value="departmental" {{ (isset($election->election_type) && $election->election_type=='departmental') ? 'selected' : '' }}>Departmental</option>
    </select>
  </div>
  <div class="mb-3">
    <label class="form-label">Status</label>
    <select name="status" class="form-select">
      <option value="upcoming" {{ (isset($election->status) && $election->status=='upcoming')?'selected':'' }}>Upcoming</option>
      <option value="ongoing" {{ (isset($election->status) && $election->status=='ongoing')?'selected':'' }}>Ongoing</option>
      <option value="completed" {{ (isset($election->status) && $election->status=='completed')?'selected':'' }}>Completed</option>
    </select>
  </div>

  <button class="btn btn-primary">Update</button>
</form>
@endsection
