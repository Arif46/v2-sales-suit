<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateMediaTable extends Migration{

    public function up(){

        Schema::create('media', function(Blueprint $table){
            $table->increments('id');
            $table->string('model')->nullable();
            $table->integer('model_id')->unsigned()->nullable();
            $table->string('original_name')->nullable();
            $table->string('file')->nullable();
            $table->string('extension')->nullable();
            $table->string('type')->nullable();
            $table->float('size', 24, 2)->nullable()->comment('Size Unit Is Bytes');
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('media');

    }
}
