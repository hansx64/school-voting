<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateElectionsTable extends Migration
{
    public function up()
    {
        Schema::create('elections', function (Blueprint $table) {
            $table->increments('election_id');
            $table->string('title', 100);
            $table->text('description')->nullable();
            $table->dateTime('start_date');
            $table->dateTime('end_date');
            $table->enum('status', ['upcoming','ongoing','completed','cancelled'])->default('upcoming');
            $table->enum('election_type', ['departmental','school']);
            $table->unsignedInteger('created_by'); // references admins.admin_id
            $table->timestamps(); // created_at, updated_at

            // foreign key
            $table->foreign('created_by')->references('admin_id')->on('admins')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('elections');
    }
}
