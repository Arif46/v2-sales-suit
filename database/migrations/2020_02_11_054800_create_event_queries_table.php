<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventQueriesTable extends Migration{

    public function up(){

        Schema::create('event_queries', function(Blueprint $table){
            $table->increments('id');
            $table->string('given_name');
            $table->string('family_name');
            $table->string('email')->nullable();
            $table->integer('mobile_country_id')->unsigned()->nullable();
            $table->string('mobile')->nullable();
            $table->integer('nationalities_id')->unsigned()->nullable();
            $table->date('birthday')->nullable();
            $table->string('gender');
            $table->integer('interest')->unsigned()->nullable();
            $table->integer('level_id')->unsigned()->nullable();
            $table->date('preferred_intake')->nullable();
            $table->integer('funding_status')->unsigned()->nullable();
            $table->text('notes')->nullable();
            $table->integer('event_id')->unsigned()->nullable();
            $table->integer('event_time_id')->unsigned()->nullable();
            $table->time('appointment_start_time')->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('event_queries');

    }
}
