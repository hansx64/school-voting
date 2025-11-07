<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>School Voting System</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <link href="{{ asset('css/app.css') }}" rel="stylesheet">
  <style>body { padding-top: 70px; }</style>
</head>
<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary fixed-top">
  <div class="container">
    <a class="navbar-brand" href="{{ route('home') }}">School Voting</a>
    <div class="collapse navbar-collapse">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="{{ route('elections.index') }}">Elections</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('positions.index') }}">Positions</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('admins.index') }}">Admins</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('students.index') }}">Students</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('candidates.index') }}">Candidates</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('votes.index') }}">Votes</a></li>
        <li class="nav-item"><a class="nav-link" href="{{ route('voter_eligibilities.index') }}">Voter Eligibilities</a></li>
      </ul>
    </div>
  </div>
</nav>

<div class="container">
  @if(session('success'))
    <div class="alert alert-success mt-3">{{ session('success') }}</div>
  @endif
  @if(session('error'))
    <div class="alert alert-danger mt-3">{{ session('error') }}</div>
  @endif

  @yield('content')
</div>
</body>
</html>
