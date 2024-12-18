<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStudentRequirementsTable extends Migration{

    public function up(){

        Schema::create('student_documents', function(Blueprint $table){

            $table->increments('id');
            $table->string('name');
            $table->string('short_name')->nullable();
            $table->boolean('status')->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('student_documents');

    }
}
