<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateInitialSetupStatusesTable extends Migration{

    public function up(){

        Schema::create('initial_setup_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->boolean('overall_setup_status')->nullable();
            $table->boolean('office_setup_status')->nullable();
            $table->boolean('market_country_setup_status')->nullable();
            $table->boolean('institute_setup_status')->nullable();
            $table->boolean('institute_group_setup_status')->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('initial_setup_statuses');

    }
}
