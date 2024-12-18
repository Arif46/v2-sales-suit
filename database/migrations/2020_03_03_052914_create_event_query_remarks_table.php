<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventQueryRemarksTable extends Migration{

    public function up(){

        Schema::create('event_query_remarks', function(Blueprint $table){
            $table->increments('id');
            $table->integer('event_query_id')->unsigned();
            $table->text('remarks')->nullable();
            $table->boolean('pin_status')->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('event_query_remarks');

    }
}
