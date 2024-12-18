<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentUniAgreementTerritoriesTable extends Migration{

    public function up(){

        Schema::create('agent_uni_agreement_territories', function(Blueprint $table){
            $table->increments('id');
            $table->integer('agent_uni_agreement_id')->unsigned();
            $table->integer('country_id')->unsigned();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_uni_agreement_territories');

    }
}
