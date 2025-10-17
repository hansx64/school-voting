<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Student;
use Illuminate\Http\Request;

class CandidateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $candidates = Candidate::with(['student', 'position.election'])->get();
        return view('candidates.index', compact('candidates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $students = Student::all();
        $positions = Position::with('election')->get();
        return view('candidates.create', compact('students', 'positions'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'position_id' => 'required|exists:positions,position_id',
            'statement' => 'nullable|string',
        ]);

        // Get election_id from position
        $position = Position::find($request->position_id);
        $election_id = $position->election_id;

        // Check if student is already a candidate for this position
        $existing = Candidate::where('student_id', $request->student_id)
                            ->where('position_id', $request->position_id)
                            ->exists();

        if ($existing) {
            return back()->withErrors(['student_id' => 'This student is already a candidate for this position.']);
        }

        Candidate::create([
            'student_id' => $request->student_id,
            'position_id' => $request->position_id,
            'election_id' => $election_id,
            'statement' => $request->statement,
        ]);

        return redirect()->route('candidates.index')->with('success', 'Candidate created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Candidate $candidate)
    {
        $candidate->load(['student', 'position.election', 'votes']);
        return view('candidates.show', compact('candidate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Candidate $candidate)
    {
        $students = Student::all();
        $positions = Position::with('election')->get();
        return view('candidates.edit', compact('candidate', 'students', 'positions'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Candidate $candidate)
    {
        $request->validate([
            'student_id' => 'required|exists:students,student_id',
            'position_id' => 'required|exists:positions,position_id',
            'statement' => 'nullable|string',
            'approved' => 'boolean',
        ]);

        // Get election_id from position
        $position = Position::find($request->position_id);
        $election_id = $position->election_id;

        // Check if student is already a candidate for this position (excluding current)
        $existing = Candidate::where('student_id', $request->student_id)
                            ->where('position_id', $request->position_id)
                            ->where('candidate_id', '!=', $candidate->candidate_id)
                            ->exists();

        if ($existing) {
            return back()->withErrors(['student_id' => 'This student is already a candidate for this position.']);
        }

        $candidate->update([
            'student_id' => $request->student_id,
            'position_id' => $request->position_id,
            'election_id' => $election_id,
            'statement' => $request->statement,
            'approved' => $request->approved ?? false,
        ]);

        return redirect()->route('candidates.index')->with('success', 'Candidate updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Candidate $candidate)
    {
        $candidate->delete();
        return redirect()->route('candidates.index')->with('success', 'Candidate deleted successfully.');
    }
}
