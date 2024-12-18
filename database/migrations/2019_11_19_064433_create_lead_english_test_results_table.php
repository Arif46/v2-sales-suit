<?php
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateLeadEnglishTestResultsTable extends Migration{

    public function up(){

        Schema::create('lead_english_test_results', function(Blueprint $table){
            $table->increments('id');
            $table->integer('lead_id')->unsigned()->nullable();
            $table->integer('lead_english_test_id')->unsigned();
            $table->integer('child_language_test_id')->unsigned();
            $table->string('result')->nullable();
            $table->timestamps();
        });

    }

    public function down(){
        Schema::dropIfExists('lead_english_test_results');
    }
    
}
