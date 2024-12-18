<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDemoBookingsTable extends Migration{


    public function up(){

        Schema::create('demo_bookings', function (Blueprint $table) {

            $table->increments('id');
            $table->string('first_name');
            $table->string('last_name');
            $table->string('company_name');
            $table->string('email');
            $table->string('timezone');
            $table->integer('phone_country_id')->unsigned();
            $table->integer('country_id')->unsigned();
            $table->string('phone');

            $table->enum(
                'status', ['pending', 'accepted', 'confirmed', 'declined']
            )->default('pending');

            $table->integer('time_slot_id')->unsigned();

            $table->integer('appointment_id')->unsigned()->nullable();

            $table->date('booking_date')->nullable();
            $table->time('booking_time')->nullable();
            $table->datetime('booking_date_time')->nullable();
            $table->string('email_token')->nullable();

            $table->integer('approver_id')->unsigned()->nullable()->comment(
                'Approver should be SAMS Admin user.'
            );

            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('demo_bookings');

    }
}
