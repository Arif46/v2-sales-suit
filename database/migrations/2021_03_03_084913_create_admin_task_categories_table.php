<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminTaskCategoriesTable extends Migration{

    public function up(){

        Schema::create('admin_task_categories', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->integer('task_time')->unsigned()->nullable();
            $table->boolean('status')->default(0);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('admin_task_categories');

    }

}
