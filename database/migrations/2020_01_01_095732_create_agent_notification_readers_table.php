<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentNotificationReadersTable extends Migration{

    public function up(){

        Schema::create('agent_notification_readers', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agent_id')->nullable();
            $table->integer('agent_notification_id')->nullable();
            $table->dateTime('read_at')->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_notification_readers');

    }
}
