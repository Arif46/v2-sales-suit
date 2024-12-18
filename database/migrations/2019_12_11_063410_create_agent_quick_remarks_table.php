<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentQuickRemarksTable extends Migration{

    public function up(){

        Schema::create('agent_quick_remarks', function(Blueprint $table){

            $table->increments('id');
            $table->integer('agent_id')->unsigned();
            $table->text('remarks');
            $table->boolean('status')->default(TRUE);
            $table->integer('created_by')->nullable()->unsigned();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('agent_quick_remarks');

    }
}
