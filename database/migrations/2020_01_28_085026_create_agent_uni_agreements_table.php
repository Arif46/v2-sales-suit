<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentUniAgreementsTable extends Migration{

    public function up(){

        Schema::create('agent_uni_agreements', function(Blueprint $table){

            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->integer('university_id')->unsigned();
            $table->date('start_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->integer('agreement_copy_id')->unsigned()->nullable();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('agent_uni_agreements');

    }
}
