<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubagentMessageMapsTable extends Migration{

    public function up(){

        Schema::create('subagent_message_maps', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('subagent_message_id')->unsigned();
            $table->integer('office_id')->unsigned()->nullable();
            $table->integer('subagent_id')->unsigned()->nullable();
            $table->string('direction')->comment('out or in');
            $table->boolean('status')->default(0);
            $table->boolean('favourite')->default(0);
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });

    }

    public function down(){

        Schema::dropIfExists('subagent_message_maps');

    }
}
