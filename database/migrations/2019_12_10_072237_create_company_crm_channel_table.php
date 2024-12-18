<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyCrmChannelTable extends Migration{

    public function up(){

        Schema::create('company_crm_channel', function(Blueprint $table){

            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->integer('crm_channel_id')->unsigned();
            $table->timestamps();
            
        });

    }

    public function down(){

        Schema::dropIfExists('company_crm_channel');

    }

}
