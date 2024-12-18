<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAppointmentActivityLogsTable extends Migration{

    public function up(){

        Schema::create('appointment_activity_logs', function (Blueprint $table){

            $table->increments('id');
            $table->integer('appointment_id')->unsigned();
            $table->text('model')->nullable();
            $table->integer('model_id')->unsigned()->nullable();
            $table->enum('type', ['email', 'status_changed'])->nullable();
            $table->text('description');
            $table->enum('creator_type', ['admin', 'agent'])->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('appointment_activity_logs');

    }

}
