<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentNotificationsTable extends Migration{

    public function up(){

        Schema::create('agent_notifications', function(Blueprint $table){
            $table->increments('id');
            $table->text('message');
            $table->string('url')->nullalbe();
            $table->softDeletes();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_notifications');

    }
}
