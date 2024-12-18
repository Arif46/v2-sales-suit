<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMailCountersTable extends Migration{

    public function up(){

        Schema::create('mail_counters', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->unsigned()->nullable();
            $table->integer('office_id')->unsigned();
            $table->integer('email_setting_id')->unsigned()->nullable();
            $table->integer('email_sent')->unsigned()->default(0);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }


    public function down(){

        Schema::dropIfExists('mail_counters');

    }
}
