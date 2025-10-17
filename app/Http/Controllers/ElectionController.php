<?php

namespace App\Http\Controllers;

use App\Models\Election;
use Illuminate\Http\Request;

class ElectionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $elections = Election::with('admin')->orderBy('start_date', 'desc')->get();
        return view('elections.index', compact('elections'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('elections.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'election_type' => 'required|in:departmental,school',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
        ]);

        Election::create([
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'election_type' => $request->election_type,
            'status' => $request->status,
            'created_by' => auth()->id(), // Assuming admin is logged in
        ]);

        return redirect()->route('elections.index')->with('success', 'Election created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Election $election)
    {
        $election->load(['admin', 'positions.candidates.student', 'votes']);
        return view('elections.show', compact('election'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Election $election)
    {
        return view('elections.edit', compact('election'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Election $election)
    {
        $request->validate([
            'title' => 'required|string|max:100',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'election_type' => 'required|in:departmental,school',
            'status' => 'required|in:upcoming,ongoing,completed,cancelled',
        ]);

        $election->update($request->only([
            'title',
            'description',
            'start_date',
            'end_date',
            'election_type',
            'status',
        ]));

        return redirect()->route('elections.index')->with('success', 'Election updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Election $election)
    {
        $election->delete();
        return redirect()->route('elections.index')->with('success', 'Election deleted successfully.');
    }
}
