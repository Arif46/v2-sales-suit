<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateManageTicketsTable extends Migration{

    public function up(){

        Schema::create('manage_tickets', function(Blueprint $table){
            $table->increments('id');
            $table->integer('department_type')->unsigned();
            $table->string('ticket_number')->nullable();
            $table->integer('creator_id')->unsigned();
            $table->string('status')->nullable();
            $table->string('description')->nullable();
            $table->integer('attachment')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('manage_tickets');

    }
}
