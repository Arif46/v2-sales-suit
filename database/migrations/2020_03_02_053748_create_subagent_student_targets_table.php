<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubagentStudentTargetsTable extends Migration{

    public function up(){

        Schema::create('subagent_student_targets', function(Blueprint $table){

            $table->increments('id');
            $table->integer('subagent_information_id')->unsigned();
            $table->integer('expected_student')->unsigned()->nullable();
            $table->year('academic_year')->nullable();
            $table->timestamps();

        });

    }


    public function down(){

        Schema::dropIfExists('subagent_student_targets');

    }
}
