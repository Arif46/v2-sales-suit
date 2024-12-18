<?php

use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CreateEnrollmentSamsApplyStatusesTable extends Migration{

    public function up(){

        Schema::create('enrollment_sams_apply_statuses', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('enrollment_id')->unsigned();
            $table->string('status');
            $table->integer('creator_id')->unsigned()->nullable();
            $table->integer('editor_id')->unsigned()->nullable();
            $table->timestamps();
        });

    }

    public function down(){

        Schema::dropIfExists('enrollment_sams_apply_statuses');

    }
}
