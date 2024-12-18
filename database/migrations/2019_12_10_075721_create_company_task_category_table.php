<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompanyTaskCategoryTable extends Migration{

    public function up(){

        Schema::create('company_task_category', function(Blueprint $table){

            $table->increments('id');
            $table->integer('company_id')->unsigned();
            $table->integer('task_category_id')->unsigned();
            $table->timestamps();

        });

    }

    public function down(){

        Schema::dropIfExists('company_task_category');

    }
}
