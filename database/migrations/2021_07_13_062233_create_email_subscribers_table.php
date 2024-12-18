<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEmailSubscribersTable extends Migration{

    public function up(){

        Schema::create('email_subscribers', function(Blueprint $table){

            $table->increments('id');
            $table->string('name')->nullable();
            $table->string('email')->unique();

            $table->enum('subscriber_group', [
                'admin_batch_email', 'others'
            ])->default('others');

            $table->boolean('active')->default(1);
            $table->timestamps();

        });

    }

    public function down(){
        Schema::dropIfExists('email_subscribers');
    }

}
