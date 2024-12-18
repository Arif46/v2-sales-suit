<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateBatchEmailSectionsTable extends Migration{

    public function up(){

        Schema::create('batch_email_sections', function(Blueprint $table){

            $table->increments('id');
            $table->integer('batch_email_id')->unsigned();
            $table->string('title')->nullable();
            $table->integer('img_id')->unsigned()->nullable();
            $table->string('btn')->nullable();
            $table->string('url')->nullable();
            $table->text('txt')->nullable();
            $table->timestamps();
            
        });

    }

    public function down(){
        Schema::dropIfExists('batch_email_sections');
    }
}
