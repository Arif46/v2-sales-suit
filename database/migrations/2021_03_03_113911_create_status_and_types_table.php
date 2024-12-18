<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateStatusAndTypesTable extends Migration{

    public function up(){

        Schema::create('status_and_types', function (Blueprint $table) {
            $table->increments('id');
            $table->enum('group', ['admin_task_types'])->nullable();
            $table->string('name');
            $table->string('value')->nullable();
            $table->string('code')->unique()->nullable();
            $table->boolean('editable')->default(0);
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('status_and_types');

    }

}
