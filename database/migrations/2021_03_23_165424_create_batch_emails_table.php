<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBatchEmailsTable extends Migration{

    public function up(){

        Schema::create('batch_emails', function (Blueprint $table){

            $table->increments('id');
            $table->enum('type', ['admin', 'offer_holder'])->default('admin');
            $table->string('subject');
            $table->longText('body');
            $table->string('send_to');
            $table->json('filter_query')->nullable();
            $table->integer('template_id')->unsigned()->nullable();
            $table->integer('country_id')->unsigned()->nullable();
            $table->datetime('draft_at')->nullable();
            $table->datetime('sent_at')->nullable();
            $table->integer('total_receiver')->unsigned()->default(0);

            $table->timestamps();

        });
        
    }

    public function down(){

        Schema::dropIfExists('batch_emails');

    }

}
