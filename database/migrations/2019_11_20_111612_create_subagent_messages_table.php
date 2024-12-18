<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubagentMessagesTable extends Migration{

    public function up(){

        Schema::create('subagent_messages', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('office_id')->unsigned()->nullable();
            $table->integer('subagent_id')->unsigned()->nullable();
            $table->integer('create_by')->unsigned();
            $table->integer('parent_id')->unsigned()->nullable();
            $table->string('subject');
            $table->text('description')->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('subagent_messages');

    }

}
