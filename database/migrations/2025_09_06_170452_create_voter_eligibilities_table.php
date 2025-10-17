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
