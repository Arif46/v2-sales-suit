<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEventQueryParticipantsTable extends Migration{

    public function up(){

        Schema::create('event_query_participants', function(Blueprint $table){
            $table->increments('id');
            $table->integer('event_query_id')->unsigned();
            $table->integer('event_participant_id')->unsigned();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('event_query_participants');

    }

}
