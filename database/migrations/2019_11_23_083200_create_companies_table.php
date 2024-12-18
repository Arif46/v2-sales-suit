<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateCompaniesTable extends Migration{

    public function up(){

        Schema::create('companies', function (Blueprint $table) {
            $table->increments('id');
            $table->string('name');
            $table->text('address')->nullable();
            $table->integer('create_by')->nullable();
            $table->integer('edit_by')->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('companies');

    }

}
