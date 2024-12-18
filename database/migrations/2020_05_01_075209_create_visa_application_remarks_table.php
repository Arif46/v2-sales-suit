<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVisaApplicationRemarksTable extends Migration{

    public function up(){

        Schema::create('visa_application_remarks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('visa_application_info_id')->unsigned();
            $table->integer('lead_id')->unsigned()->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('pin_status')->nullable()->default(0);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('visa_application_remarks');

    }

}
