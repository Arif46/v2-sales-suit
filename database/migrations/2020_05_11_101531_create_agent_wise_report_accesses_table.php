<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentWiseReportAccessesTable extends Migration{

    public function up(){

        Schema::create('agent_wise_report_accesses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agent_wise_report_id')->unsigned();
            $table->integer('agent_id')->unsigned();
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_wise_report_accesses');

    }

}
