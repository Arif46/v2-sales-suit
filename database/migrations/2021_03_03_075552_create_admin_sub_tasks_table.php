<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminSubTasksTable extends Migration{

    public function up(){

        Schema::create('admin_sub_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('admin_task_id');
            $table->string('title');
            $table->timestamps();
            $table->softDeletes();

        });

    }

    public function down(){

        Schema::dropIfExists('admin_sub_tasks');

    }
}
