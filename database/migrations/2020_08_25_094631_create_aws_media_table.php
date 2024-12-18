<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateAwsMediaTable extends Migration{

    public function up(){

        Schema::create('aws_media', function (Blueprint $table) {
            $table->increments('id');
            $table->string('model')->nullable();
            $table->integer('model_id')->unsigned()->nullable();

            $table->enum('document_type', [
                'not_specified',
                'enrollment_application',
                'application_form'
            ])->nullable();

            $table->integer('company_id')->unsigned()->nullable();
            $table->integer('lead_id')->unsigned()->nullable();
            $table->integer('enrollment_id')->unsigned()->nullable();
            $table->string('original_name')->nullable();
            $table->string('file')->nullable();
            $table->string('extension')->nullable();
            $table->string('type')->nullable();
            $table->float('size', 24, 2)->nullable()->comment('Size Unit Is Bytes');

            $table->enum('creator_type', [
                'admin',
                'agent',
                'sub_agent',
                'applyuser',
                'student'
            ])->nullable();

            $table->integer('creator_id')->unsigned()->nullable();

            $table->timestamps();
            
        });

    }


    public function down(){

        Schema::dropIfExists('aws_media');

    }
}
