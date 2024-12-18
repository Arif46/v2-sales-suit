<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAdminTasksTable extends Migration{

    public function up(){

        Schema::create('admin_tasks', function (Blueprint $table) {
            $table->increments('id');
            $table->string('title');

            $table->enum('task_status', [
                'Created', 'Start', 'Pause', 'Finish'
            ])->default('Created');

            $table->boolean('priority')->default(0);
            $table->boolean('pin_status')->default(0);

            $table->text('description');

            $table->integer('task_category_id')->unsigned()->nullable();
            $table->integer('task_type_id')->unsigned()->nullable();
            $table->integer('task_file')->unsigned()->nullable();


            $table->string('tag')->nullable();

            $table->datetime('task_date_time');
            $table->datetime('task_end_date_time')->nullable();

            $table->boolean('task_repeat')->default(0);
            $table->boolean('accepted')->default(0);
            
            $table->smallInteger('task_end')->unsigned()->nullable();

            $table->integer('task_category_id')->unsigned()->nullable();

            $table->enum('creator_type', [
                'Admin'
            ])->default('Admin');

            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();

            $table->timestamps();
            $table->softDeletes();

        });

    }

    public function down(){

        Schema::dropIfExists('admin_tasks');

    }

}
