<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentWiseReportsTable extends Migration{

    public function up(){

        Schema::create('agent_wise_reports', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agent_id')->unsigned();
            $table->string('report_name');
            $table->boolean('status')->default(1);
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_wise_reports');

    }
}
