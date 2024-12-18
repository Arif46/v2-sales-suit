<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAgentWiseReportDetailsTable extends Migration{

    public function up(){

        Schema::create('agent_wise_report_details', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('agent_wise_report_id')->unsigned();
            $table->integer('lead_id')->unsigned();
            $table->integer('enrollment_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('agent_wise_report_details');

    }
}
