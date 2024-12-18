<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyEventTypeTable extends Migration{

    public function up(){

        Schema::create('company_event_type', function (Blueprint $table){

            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->integer('event_type_id')->unsigned();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('company_event_type');

    }
}
