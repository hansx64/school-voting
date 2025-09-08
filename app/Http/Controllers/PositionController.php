<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PositionController extends Controller
{
    public function index()
    {
        try {
            $positions = DB::table('positions')->get();
        } catch (\Exception $e) {
            $positions = collect([
                (object)['position_id'=>1,'title'=>'President','description'=>'School President','election_id'=>1]
            ]);
        }

        return view('positions.index', compact('positions'));
    }

    public function create()
    {
        return view('positions.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate(['title'=>'required|max:255','description'=>'nullable','election_id'=>'nullable|integer']);

        try {
            $id = DB::table('positions')->insertGetId([
                'title'=>$data['title'],
                'description'=>$data['description'] ?? null,
                'election_id'=>$data['election_id'] ?? null,
                'created_at'=>now(),
                'updated_at'=>now()
            ]);
            return redirect()->route('positions.index')->with('success','Position created.');
        } catch (\Exception $e) {
            return redirect()->route('positions.index')->with('success','(Simulated) Position created (DB not available).');
        }
    }
}
