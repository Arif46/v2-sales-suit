<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminTaskActivitiesTable extends Migration{

    public function up(){

        Schema::create('admin_task_activities', function(Blueprint $table){

            $table->increments('id');
            $table->integer('admin_task_id')->unsigned();
            $table->smallInteger('task_time')->unsigned()->nullable();
            $table->datetime('start_time')->nullable();
            $table->datetime('end_time')->nullable();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('admin_task_activities');

    }

}
