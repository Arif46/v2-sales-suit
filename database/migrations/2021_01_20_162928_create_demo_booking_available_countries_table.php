<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateDemoBookingAvailableCountriesTable extends Migration{

    public function up(){

        Schema::create('demo_booking_available_countries', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('admin_id')->unsigned();
            $table->integer('country_id')->unsigned();
            $table->boolean('is_included')->default(1);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('demo_booking_available_countries');

    }
}
