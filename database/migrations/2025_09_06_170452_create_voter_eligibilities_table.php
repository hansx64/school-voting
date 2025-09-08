<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVoterEligibilitiesTable extends Migration
{
    public function up()
    {
        Schema::create('voter_eligibilities', function (Blueprint $table) {
            $table->increments('eligibility_id');
            $table->unsignedInteger('election_id');
            $table->unsignedInteger('student_id');
            $table->boolean('has_voted')->default(false);
            $table->boolean('is_eligible')->default(true);
            $table->timestamp('last_updated')->useCurrent();
            $table->timestamps();

            $table->foreign('election_id')->references('election_id')->on('elections')->onDelete('cascade');
            $table->foreign('student_id')->references('student_id')->on('students')->onDelete('cascade');

            $table->unique(['election_id','student_id'], 'unique_voter_eligibility');
        });
    }

    public function down()
    {
        Schema::dropIfExists('voter_eligibilities');
    }
}

public function store(Request $request)
{
    $data = $request->validate([
        'election_id' => 'required|integer|exists:elections,election_id',
        'position_id' => 'required|integer|exists:positions,position_id',
        'candidate_id' => 'required|integer|exists:candidates,candidate_id',
        'voter_id' => 'required|integer|exists:students,student_id',
    ]);

    $elig = \App\Models\VoterEligibility::firstOrCreate(
        ['election_id' => $data['election_id'], 'student_id' => $data['voter_id']],
        ['is_eligible' => true, 'has_voted' => false]
    );

    if (! $elig->is_eligible) {
        return back()->with('error', 'You are not eligible to vote in this election.');
    }

    if ($elig->has_voted) {
        return back()->with('error', 'You have already voted in this election.');
    }

    $vote = \App\Models\Vote::create([
        'election_id' => $data['election_id'],
        'position_id' => $data['position_id'],
        'candidate_id' => $data['candidate_id'],
        'voter_id' => $data['voter_id'],
        'ip_address' => $request->ip(),
    ]);

    $elig->has_voted = true;
    $elig->last_updated = now();
    $elig->save();

    return redirect()->route('elections.show', $data['election_id'])->with('success','Vote recorded. Thank you!');
}
