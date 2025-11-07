<?php

namespace App\Http\Controllers;

use App\Models\Election;
use App\Models\Student;
use App\Models\VoterEligibility;
use Illuminate\Http\Request;

class VoterEligibilityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $voterEligibilities = VoterEligibility::with(['election', 'student'])->get();
        return view('voter_eligibilities.index', compact('voterEligibilities'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $elections = Election::all();
        $students = Student::all();
        return view('voter_eligibilities.create', compact('elections', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,election_id',
            'student_id' => 'required|exists:students,student_id',
            'is_eligible' => 'boolean',
        ]);

        // Check if already exists
        $existing = VoterEligibility::where('election_id', $request->election_id)
                                   ->where('student_id', $request->student_id)
                                   ->exists();

        if ($existing) {
            return back()->withErrors(['student_id' => 'This student is already registered for this election.']);
        }

        VoterEligibility::create([
            'election_id' => $request->election_id,
            'student_id' => $request->student_id,
            'has_voted' => false,
            'is_eligible' => $request->is_eligible ?? true,
            'last_updated' => now(),
        ]);

        return redirect()->route('voter_eligibilities.index')->with('success', 'Voter eligibility created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(VoterEligibility $voterEligibility)
    {
        $voterEligibility->load(['election', 'student']);
        return view('voter_eligibilities.show', compact('voterEligibility'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(VoterEligibility $voterEligibility)
    {
        $elections = Election::all();
        $students = Student::all();
        return view('voter_eligibilities.edit', compact('voterEligibility', 'elections', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, VoterEligibility $voterEligibility)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,election_id',
            'student_id' => 'required|exists:students,student_id',
            'has_voted' => 'boolean',
            'is_eligible' => 'boolean',
        ]);

        // Check if another record exists with same election and student
        $existing = VoterEligibility::where('election_id', $request->election_id)
                                   ->where('student_id', $request->student_id)
                                   ->where('eligibility_id', '!=', $voterEligibility->eligibility_id)
                                   ->exists();

        if ($existing) {
            return back()->withErrors(['student_id' => 'This student is already registered for this election.']);
        }

        $voterEligibility->update([
            'election_id' => $request->election_id,
            'student_id' => $request->student_id,
            'has_voted' => $request->has_voted ?? false,
            'is_eligible' => $request->is_eligible ?? true,
            'last_updated' => now(),
        ]);

        return redirect()->route('voter_eligibilities.index')->with('success', 'Voter eligibility updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(VoterEligibility $voterEligibility)
    {
        $voterEligibility->delete();
        return redirect()->route('voter_eligibilities.index')->with('success', 'Voter eligibility deleted successfully.');
    }
}
