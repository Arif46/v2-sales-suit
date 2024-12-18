<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAppointmentClientsTable extends Migration{

    public function up(){

        Schema::create('appointment_clients', function (Blueprint $table){

            $table->increments('id');
            $table->integer('appointment_id')->unsigned();
            $table->integer('country_id')->unsinged()->comment('Current Location.');
            $table->string('timezone')->nullable();
            $table->string('name');
            $table->string('email_address');
            $table->tinyInteger('emailed')->default(0)->unsigned();

            $table->enum('appointment_status', [
                'Pending', 'Confirmed', 'No Show', 'Canceled', 'Rescheduled'
            ])->default('Pending');

            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('appointment_clients');

    }
}
