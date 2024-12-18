<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDemoBookingAvailableTimesTable extends Migration{

    public function up(){

        Schema::create('demo_booking_available_times', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('available_date_id')->unsigned();
            $table->integer('admin_id')->unsigned();
            $table->integer('country_id')->unsigned();
            $table->integer('time_slot_id')->unsigned();
            $table->date('available_date');
            $table->time('available_time');
            $table->datetime('available_date_time');
            $table->enum('status', ['available', 'booked'])->default('available');
            $table->integer('demo_booking_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('demo_booking_available_times');
    }

}
