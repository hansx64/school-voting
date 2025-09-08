<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ElectionController extends Controller
{
    public function index()
    {
        try {
            $elections = DB::table('elections')->orderBy('start_date','desc')->get();
        } catch (\Exception $e) {
            // DB not ready: fallback sample data so page still loads
            $elections = collect([
                (object)[
                    'election_id' => 1,
                    'title' => 'Sample School Election',
                    'election_type' => 'school',
                    'start_date' => '2025-09-01 08:00:00',
                    'end_date' => '2025-09-02 17:00:00',
                    'status' => 'upcoming'
                ]
            ]);
        }

        return view('elections.index', compact('elections'));
    }

    public function create()
    {
        return view('elections.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'election_type' => 'required'
        ]);

        try {
            $id = DB::table('elections')->insertGetId([
                'title' => $data['title'],
                'description' => $data['description'] ?? null,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
                'election_type' => $data['election_type'],
                'status' => 'upcoming',
                'created_at' => now(),
                'updated_at' => now()
            ]);
            return redirect()->route('elections.show', $id)->with('success','Election created.');
        } catch (\Exception $e) {
            // DB not available — simulate success
            return redirect()->route('elections.index')->with('success','(Simulated) Election created (DB not available).');
        }
    }

    public function show($id)
    {
        try {
            $election = DB::table('elections')->where('election_id',$id)->first();
            if (! $election) $election = DB::table('elections')->where('id',$id)->first();
        } catch (\Exception $e) {
            $election = (object)[
                'election_id' => $id,
                'title' => 'Sample Election (no DB)',
                'description' => 'Description not available',
                'start_date' => now(),
                'end_date' => now()->addDay(),
                'election_type' => 'school',
                'status' => 'upcoming'
            ];
        }

        return view('elections.show', compact('election'));
    }

    public function edit($id)
    {
        try {
            $election = DB::table('elections')->where('election_id',$id)->first();
            if (! $election) $election = DB::table('elections')->where('id',$id)->first();
        } catch (\Exception $e) {
            $election = (object)[
                'election_id' => $id,
                'title' => 'Sample Election (no DB)',
                'description' => '',
                'start_date' => now(),
                'end_date' => now()->addDay(),
                'election_type' => 'school',
                'status' => 'upcoming'
            ];
        }

        return view('elections.edit', compact('election'));
    }

    public function update(Request $request, $id)
    {
        $data = $request->validate([
            'title' => 'required|max:255',
            'description' => 'nullable',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'election_type' => 'required',
            'status' => 'required'
        ]);

        try {
            DB::table('elections')->where('election_id',$id)->update([
                'title'=>$data['title'],
                'description'=>$data['description'] ?? null,
                'start_date'=>$data['start_date'],
                'end_date'=>$data['end_date'],
                'election_type'=>$data['election_type'],
                'status'=>$data['status'],
                'updated_at'=>now()
            ]);
            return redirect()->route('elections.show',$id)->with('success','Election updated.');
        } catch (\Exception $e) {
            return redirect()->route('elections.index')->with('success','(Simulated) Election updated (DB not available).');
        }
    }

    public function destroy($id)
    {
        try {
            DB::table('elections')->where('election_id',$id)->orWhere('id',$id)->delete();
            return redirect()->route('elections.index')->with('success','Election deleted.');
        } catch (\Exception $e) {
            return redirect()->route('elections.index')->with('success','(Simulated) Election deleted (DB not available).');
        }
    }
}
