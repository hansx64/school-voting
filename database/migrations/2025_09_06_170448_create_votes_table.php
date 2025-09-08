<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateVotesTable extends Migration
{
    public function up()
    {
        Schema::create('votes', function (Blueprint $table) {
            $table->increments('vote_id');
            $table->unsignedInteger('election_id');
            $table->unsignedInteger('position_id');
            $table->unsignedInteger('candidate_id');
            $table->unsignedInteger('voter_id'); // refers to students.student_id
            $table->dateTime('timestamp')->useCurrent();
            $table->string('ip_address', 45);
            $table->timestamps();

            $table->foreign('election_id')->references('election_id')->on('elections')->onDelete('cascade');
            $table->foreign('position_id')->references('position_id')->on('positions')->onDelete('cascade');
            $table->foreign('candidate_id')->references('candidate_id')->on('candidates')->onDelete('cascade');
            $table->foreign('voter_id')->references('student_id')->on('students')->onDelete('cascade');

            // optional: prevent duplicate votes for same voter/position in an election
            $table->unique(['election_id','position_id','voter_id'], 'unique_vote_per_position');
        });
    }

    public function down()
    {
        Schema::dropIfExists('votes');
    }
}
