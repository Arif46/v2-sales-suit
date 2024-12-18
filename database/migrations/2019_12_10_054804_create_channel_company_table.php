<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateChannelCompanyTable extends Migration{

    public function up(){

        Schema::create('channel_company', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('channel_id')->unsigned();
            $table->integer('company_id')->unsigned();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('channel_company');

    }
}
