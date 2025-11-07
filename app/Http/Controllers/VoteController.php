<?php

namespace App\Http\Controllers;

use App\Models\Candidate;
use App\Models\Election;
use App\Models\Position;
use App\Models\Student;
use App\Models\Vote;
use App\Models\VoterEligibility;
use Illuminate\Http\Request;

class VoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $votes = Vote::with(['election', 'position', 'candidate.student', 'voter'])->orderBy('timestamp', 'desc')->get();
        return view('votes.index', compact('votes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $elections = Election::where('status', 'ongoing')->get();
        $positions = Position::with('election')->get();
        $candidates = Candidate::with(['student', 'position.election'])->where('approved', true)->get();
        $students = Student::all();
        return view('votes.create', compact('elections', 'positions', 'candidates', 'students'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'election_id' => 'required|exists:elections,election_id',
            'position_id' => 'required|exists:positions,position_id',
            'candidate_id' => 'required|exists:candidates,candidate_id',
            'voter_id' => 'required|exists:students,student_id',
        ]);

        // Check if election is ongoing
        $election = Election::find($request->election_id);
        if ($election->status !== 'ongoing') {
            return back()->withErrors(['election_id' => 'Voting is not open for this election.']);
        }

        // Check voter eligibility
        $eligibility = VoterEligibility::where('election_id', $request->election_id)
                                      ->where('student_id', $request->voter_id)
                                      ->first();

        if (!$eligibility || !$eligibility->is_eligible || $eligibility->has_voted) {
            return back()->withErrors(['voter_id' => 'This student is not eligible to vote or has already voted.']);
        }

        // Check if already voted for this position
        $existingVote = Vote::where('election_id', $request->election_id)
                           ->where('position_id', $request->position_id)
                           ->where('voter_id', $request->voter_id)
                           ->exists();

        if ($existingVote) {
            return back()->withErrors(['voter_id' => 'This student has already voted for this position.']);
        }

        // Verify candidate is for the correct position and election
        $candidate = Candidate::find($request->candidate_id);
        if ($candidate->position_id != $request->position_id || $candidate->election_id != $request->election_id) {
            return back()->withErrors(['candidate_id' => 'Invalid candidate for this position.']);
        }

        Vote::create([
            'election_id' => $request->election_id,
            'position_id' => $request->position_id,
            'candidate_id' => $request->candidate_id,
            'voter_id' => $request->voter_id,
            'timestamp' => now(),
            'ip_address' => $request->ip(),
        ]);

        // Update voter eligibility
        $eligibility->has_voted = true;
        $eligibility->last_updated = now();
        $eligibility->save();

        return redirect()->route('votes.index')->with('success', 'Vote recorded successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Vote $vote)
    {
        $vote->load(['election', 'position', 'candidate.student', 'voter']);
        return view('votes.show', compact('vote'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Vote $vote)
    {
        // Votes should not be editable for integrity, but if needed:
        $elections = Election::all();
        $positions = Position::all();
        $candidates = Candidate::all();
        $students = Student::all();
        return view('votes.edit', compact('vote', 'elections', 'positions', 'candidates', 'students'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Vote $vote)
    {
        // For security, votes should not be updatable. This is just for completeness.
        $request->validate([
            'election_id' => 'required|exists:elections,election_id',
            'position_id' => 'required|exists:positions,position_id',
            'candidate_id' => 'required|exists:candidates,candidate_id',
            'voter_id' => 'required|exists:students,student_id',
        ]);

        $vote->update($request->only(['election_id', 'position_id', 'candidate_id', 'voter_id']));
        return redirect()->route('votes.index')->with('success', 'Vote updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Vote $vote)
    {
        $vote->delete();
        return redirect()->route('votes.index')->with('success', 'Vote deleted successfully.');
    }
}
