<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVisaApplicationInfosTable extends Migration{

    public function up(){

        Schema::create('visa_application_infos', function (Blueprint $table){
            $table->increments('id');
            $table->integer('enrollment_id')->unsigned();
            $table->string('visa_type')->nullable();
            $table->decimal('visa_fee', 10, 2)->nullable()->default(0);
            $table->datetime('appointment_date')->nullable();
            $table->string('embassy_decision')->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('visa_application_infos');

    }

}
