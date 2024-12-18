<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateSubleadStatusReasonsTable extends Migration{

    public function up(){

        Schema::create('sublead_status_reasons', function(Blueprint $table){

            $table->increments('id');
            $table->integer('lead_id')->unsigned();

            $table->integer('status_id')->unsigned()->comment(
                '1=Applied, 2=Approved, 3=On Hold, 4=Declined'
            );

            $table->text('reason');
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('sublead_status_reasons');

    }
    
}
