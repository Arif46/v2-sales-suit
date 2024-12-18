<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreatePackageAddonsTable extends Migration{

    public function up(){

        Schema::create('package_addons', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('package_id')->unsigned();
            $table->integer('unit_quantity')->unsigned();
            $table->enum('unit_type', ['number', 'GB'])->default('number');

            $table->enum('feature_type', ['user', 'email', 'storage']);
            $table->decimal('feature_price', 10, 2);

            $table->integer('additional_user')->unsigned()->nullable();
            $table->integer('additional_email')->unsigned()->nullable();
            $table->decimal('additional_storage', 10, 2)->comment('In GB')->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('package_addons');

    }
}
