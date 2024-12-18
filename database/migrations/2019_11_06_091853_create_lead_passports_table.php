<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeadPassportsTable extends Migration{

    public function up(){

        Schema::create('lead_passports', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('lead_id')->unsigned();
            $table->string('passport_number');
            $table->string('place_of_issue')->nullable();
            $table->string('file')->nullable();
            $table->date('issue_date');
            $table->date('expire_date');
            $table->integer('create_by')->unsigned()->nullable();
            $table->integer('edit_by')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('lead_passports');
    }
}
