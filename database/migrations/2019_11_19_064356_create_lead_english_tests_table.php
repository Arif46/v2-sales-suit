<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeadEnglishTestsTable extends Migration{

    public function up(){

        Schema::create('lead_english_tests', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('lead_id')->unsigned();
            $table->integer('language_test_id')->unsigned();
            $table->date('test_date')->nullable();
            $table->date('expiration_date')->nullable();
            $table->integer('create_by')->unsigned()->nullable();
            $table->integer('edit_by')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('lead_english_tests');

    }
}
