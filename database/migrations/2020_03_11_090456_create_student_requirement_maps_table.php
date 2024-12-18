<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentRequirementMapsTable extends Migration{

    public function up(){

        Schema::create('student_requirement_maps', function(Blueprint $table){

            $table->increments('id');
            $table->integer('lead_id')->unsigned();
            $table->integer('student_requirement_id')->unsigned();
            $table->boolean('received')->nullable()->comment('Document receive status');
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('student_document_requirements');

    }

}
