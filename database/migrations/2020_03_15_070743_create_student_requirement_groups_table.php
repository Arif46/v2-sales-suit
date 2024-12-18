<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentRequirementGroupsTable extends Migration{

    public function up(){

        Schema::create('student_requirement_groups', function(Blueprint $table){
            $table->increments('id');
            $table->string('name');
            $table->boolean('status')->default(1)->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('student_requirement_groups');
    }
    
}
