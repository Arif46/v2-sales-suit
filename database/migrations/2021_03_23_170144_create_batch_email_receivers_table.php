<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBatchEmailReceiversTable extends Migration{

    public function up(){

        Schema::create('batch_email_receivers', function (Blueprint $table){

            $table->increments('id');
            $table->integer('batch_email_id')->unsigned();
            $table->string('model')->nullable();
            $table->integer('model_id')->unsigned()->nullable();
            $table->string('name')->nullable();
            $table->string('email')->nullable();

            $table->enum('status', [
                'pending', 'sent', 'opened'
            ])->default('pending');

            $table->datetime('sent_at')->nullable();
            $table->datetime('opened_at')->nullable();

            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('batch_email_receivers');

    }

}
