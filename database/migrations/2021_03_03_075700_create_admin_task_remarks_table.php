<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminTaskRemarksTable extends Migration{

    public function up(){

        Schema::create('admin_task_remarks', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('admin_task_id')->unsigned();
            $table->text('remarks');
            $table->boolean('pin_status')->default(0);
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('admin_task_remarks');

    }

}
