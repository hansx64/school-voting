@extends('layouts.app')

@section('content')
<div class="container">
    <h1 class="mb-4">Voter Eligibilities</h1>
    <a href="{{ route('voter_eligibilities.create') }}" class="btn btn-primary mb-3"><i class="fas fa-plus"></i> Create New Voter Eligibility</a>
    <div class="card">
        <div class="card-header">
            Voter Eligibility List
        </div>
        <div class="card-body">
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Election</th>
                        <th>Student</th>
                        <th>Has Voted</th>
                        <th>Is Eligible</th>
                        <th>Last Updated</th>
                        <th>Created At</th>
                        <th>Updated At</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($voterEligibilities as $eligibility)
                    <tr>
                        <td>{{ $eligibility->eligibility_id }}</td>
                        <td>{{ $eligibility->election->title }}</td>
                        <td>{{ $eligibility->student->first_name }} {{ $eligibility->student->last_name }}</td>
                        <td>{{ $eligibility->has_voted ? 'Yes' : 'No' }}</td>
                        <td>{{ $eligibility->is_eligible ? 'Yes' : 'No' }}</td>
                        <td>{{ $eligibility->last_updated->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $eligibility->created_at->format('Y-m-d H:i:s') }}</td>
                        <td>{{ $eligibility->updated_at->format('Y-m-d H:i:s') }}</td>
                        <td>
                            <a href="{{ route('voter_eligibilities.show', $eligibility) }}" class="btn btn-sm btn-info" title="View Voter Eligibility"><i class="fas fa-eye"></i> View</a>
                            <a href="{{ route('voter_eligibilities.edit', $eligibility) }}" class="btn btn-sm btn-warning" title="Edit Voter Eligibility"><i class="fas fa-edit"></i> Edit</a>
                            <form action="{{ route('voter_eligibilities.destroy', $eligibility) }}" method="POST" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure?')" title="Delete Voter Eligibility"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
