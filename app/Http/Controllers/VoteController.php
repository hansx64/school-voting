<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class VoteController extends Controller
{
    public function index()
    {
        try {
            $votes = DB::table('votes')->orderBy('timestamp','desc')->get();
        } catch (\Exception $e) {
            $votes = collect();
        }
        return view('votes.index', compact('votes'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'election_id' => 'required|integer',
            'position_id' => 'required|integer',
            'candidate_id' => 'required|integer',
            'voter_id' => 'required|integer',
        ]);

        try {
            DB::table('votes')->insert([
                'election_id'=>$data['election_id'],
                'position_id'=>$data['position_id'],
                'candidate_id'=>$data['candidate_id'],
                'voter_id'=>$data['voter_id'],
                'ip_address'=>$request->ip(),
                'timestamp'=>now(),
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
            return back()->with('success','Vote recorded.');
        } catch (\Exception $e) {
            return back()->with('success','(Simulated) Vote recorded (DB not available).');
        }
    }

    public function show($id)
    {
        try {
            $vote = DB::table('votes')->where('vote_id',$id)->first();
        } catch (\Exception $e) {
            $vote = null;
        }
        return view('votes.show', compact('vote'));
    }
}
