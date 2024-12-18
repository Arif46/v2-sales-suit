<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateVisaApplicationCrmsTable extends Migration{

    public function up(){

        Schema::create('visa_application_crms', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('visa_application_info_id')->unsigned();
            $table->integer('lead_id')->unsigned()->nullable();
            $table->integer('channel_id')->unsigned()->nullable();
            $table->integer('purpose_id')->unsigned()->nullable();
            $table->integer('crm_type')->unsigned()->nullable();
            $table->text('remarks')->nullable();
            $table->boolean('status')->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('visa_application_crms');

    }
    
}
